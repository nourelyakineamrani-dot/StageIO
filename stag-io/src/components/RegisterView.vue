<template>
  <div class="auth-wrapper">
    <div class="container d-flex align-items-center justify-content-center h-100">
      <div class="glass-card shadow-lg animate-fade-in col-lg-9 col-11 g-0">
        <div class="row g-0 h-100">
          
          <div class="col-md-5 d-none d-md-block register-image">
            <div class="image-overlay d-flex align-items-center justify-content-center p-4 text-center text-white">
              <div>
                <h4 class="fw-bold">Join Our Family</h4>
                <p class="x-small">Start your professional journey with Stag.io today</p>
              </div>
            </div>
          </div>

          <div class="col-md-7 auth-col p-4 d-flex flex-column justify-content-center">
            <div class="brand-logo text-center">Stag.io</div>
            <h5 class="text-center mb-4 text-muted fs-6">Create New Account</h5>
            
            <form @submit.prevent="handleRegister" class="row g-3">
              <div class="col-md-6">
                <label class="form-label x-small">Full Name</label>
                <input v-model="form.name" type="text" class="form-control custom-input" :class="{ 'is-invalid': nameError || errors.name }" placeholder="Full Name" required>
                <div v-if="nameError" class="invalid-feedback x-small">{{ nameError }}</div>
                <div v-if="errors.name" class="invalid-feedback x-small">{{ errors.name }}</div>
              </div>
              
              <div class="col-md-6">
                <label class="form-label x-small">Email</label>
                <input 
                  v-model="form.email" 
                  type="email" 
                  class="form-control custom-input" 
                  :class="{ 'is-invalid': emailError || errors.email }"
                  :placeholder="emailPlaceholder"
                  @input="validateEmail"
                  required
                >
                <div v-if="emailError" class="invalid-feedback x-small">
                  {{ emailError }}
                </div>
                <div v-if="errors.email" class="invalid-feedback x-small">
                  {{ errors.email }}
                </div>
                <div v-if="isStudent && !emailError && form.email && isValidUniversityEmail && !errors.email" class="valid-feedback x-small">
                  ✓ Valid university email
                </div>
              </div>
              
              <div class="col-12">
                <label class="form-label x-small">User Type</label>
                <select v-model="form.role" class="form-select custom-input" @change="onRoleChange">
                  <option value="student">Student</option>
                  <option value="company">Company</option>
                </select>
              </div>

              <div class="col-12" v-if="form.role === 'company'">
                <label class="form-label x-small">Commercial registration number (NIF)</label>
                <input 
                  v-model="form.registration_number" 
                  type="text" 
                  class="form-control custom-input" 
                  :class="{ 'is-invalid': registrationNumberError || errors.registration_number }"
                  placeholder="••••••••"
                  @input="validateRegistrationNumber"
                  maxlength="20"
                >
                <div v-if="registrationNumberError" class="invalid-feedback x-small">
                  {{ registrationNumberError }}
                </div>
                <div v-if="errors.registration_number" class="invalid-feedback x-small">
                  {{ errors.registration_number }}
                </div>
              </div>
              
              <div class="col-md-6">
                <label class="form-label x-small">Password</label>
                <input v-model="form.password" type="password" class="form-control custom-input" :class="{ 'is-invalid': errors.password }" placeholder="••••••••" required>
                <div v-if="errors.password" class="invalid-feedback x-small">{{ errors.password }}</div>
              </div>
              
              <div class="col-md-6">
                <label class="form-label x-small">Confirm Password</label>
                <input v-model="form.password_confirmation" type="password" class="form-control custom-input" :class="{ 'is-invalid': errors.password_confirmation }" placeholder="••••••••" required>
                <div v-if="errors.password_confirmation" class="invalid-feedback x-small">{{ errors.password_confirmation }}</div>
              </div>

              <div class="col-12 mt-4">
                <button type="submit" class="btn btn-auth w-100 py-2 shadow-sm" :disabled="loading || !isFormValid">
                  {{ loading ? 'Processing...' : 'Confirm Registration' }}
                </button>
              </div>
            </form>

            <div class="footer-links text-center mt-3 x-small">
              <span>Already have an account?</span>
              <router-link to="/" class="ms-2 fw-bold text-decoration-none color-beige">Login</router-link>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import axios from 'axios';
import { useRouter } from 'vue-router';

const router = useRouter();
const loading = ref(false);
const errors = ref({});
const emailError = ref('');
const registrationNumberError = ref('');
const nameError = ref('');

// قائمة الولايات الجزائرية (01 إلى 58)
const validWilayas = Array.from({ length: 58 }, (_, i) => String(i + 1).padStart(2, '0'));

const form = ref({ 
  name: '', 
  email: '', 
  password: '', 
  password_confirmation: '', 
  role: 'student',
  registration_number: ''
});

// Check if user is a student
const isStudent = computed(() => form.value.role === 'student');

// Placeholder text based on user type
const emailPlaceholder = computed(() => {
  return isStudent.value ? 'name@univ.dz' : 'company@example.com';
});

// ✅ التحقق من صحة البريد الجامعي
const isValidUniversityEmail = computed(() => {
  if (!form.value.email || !isStudent.value) return false;
  const email = form.value.email.toLowerCase();
  return email.endsWith('@univ.dz');
});

// ✅ دالة التحقق من البريد (تعمل في الوقت الفعلي)
const validateEmail = () => {
  const email = form.value.email;
  if (!email) {
    emailError.value = '';
    return false;
  }
  
  if (form.value.role === 'student') {
    if (!email.endsWith('@univ.dz')) {
      emailError.value = 'Students must use a university email address (example: name@univ.dz)';
      return false;
    }
    emailError.value = '';
    return true;
  } else {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
      emailError.value = 'Please enter a valid email address';
      return false;
    }
    emailError.value = '';
    return true;
  }
};

// ✅ التحقق من الاسم (الطول فقط - التكرار يتحقق في الخادم)
const validateName = () => {
  const name = form.value.name;
  if (!name) {
    nameError.value = '';
    return false;
  }
  if (name.length < 3) {
    nameError.value = 'Name must be at least 3 characters';
    return false;
  }
  nameError.value = '';
  return true;
};

// ✅ دالة التحقق من صيغة رقم السجل التجاري
const validateRegistrationNumber = () => {
  const value = form.value.registration_number;
  
  let cleanValue = value.replace(/[\s\-]/g, '');
  if (cleanValue !== value) {
    form.value.registration_number = cleanValue;
  }
  
  if (!cleanValue) {
    registrationNumberError.value = '';
    return false;
  }
  
  if (cleanValue.length !== 15 && cleanValue.length !== 20) {
    registrationNumberError.value = 'Incorrect commercial registration number';
    return false;
  }
  
  if (!/^\d+$/.test(cleanValue)) {
    registrationNumberError.value = 'Incorrect commercial registration number';
    return false;
  }
  
  const firstTwoDigits = cleanValue.substring(0, 2);
  if (!validWilayas.includes(firstTwoDigits)) {
    registrationNumberError.value = 'incorrect commercial registration number';
    return false;
  }
  
  registrationNumberError.value = '';
  return true;
};

// ✅ التحقق من صحة النموذج بالكامل
const isFormValid = computed(() => {
  // التحقق من الاسم (الطول فقط)
  if (!form.value.name || form.value.name.length < 3) {
    return false;
  }
  
  // التحقق من البريد
  if (!validateEmail()) {
    return false;
  }
  
  // التحقق من الحقول الأساسية
  if (!form.value.password || !form.value.password_confirmation) {
    return false;
  }
  
  // التحقق من تطابق كلمة المرور
  if (form.value.password !== form.value.password_confirmation) {
    return false;
  }
  
  // إذا كان المستخدم شركة، تحقق من رقم السجل التجاري
  if (form.value.role === 'company') {
    return validateRegistrationNumber() && registrationNumberError.value === '';
  }
  
  return true;
});

// عند تغيير نوع المستخدم
const onRoleChange = () => {
  // إعادة تعيين أخطاء البريد والاسم
  emailError.value = '';
  nameError.value = '';
  errors.value = {};
  
  // إعادة التحقق من البريد
  if (form.value.email) {
    validateEmail();
  }
  
  // إعادة تعيين رقم السجل التجاري
  if (form.value.role !== 'company') {
    form.value.registration_number = '';
    registrationNumberError.value = '';
  }
};

// مراقبة التغييرات على البريد
watch(() => form.value.email, () => {
  validateEmail();
  // مسح خطأ الخادم عند تغيير البريد
  if (errors.value.email) {
    delete errors.value.email;
  }
});

// مراقبة التغييرات على الاسم
watch(() => form.value.name, () => {
  validateName();
  // مسح خطأ الخادم عند تغيير الاسم
  if (errors.value.name) {
    delete errors.value.name;
  }
});

// مراقبة التغييرات على رقم السجل التجاري
watch(() => form.value.registration_number, () => {
  if (form.value.role === 'company') {
    validateRegistrationNumber();
    if (errors.value.registration_number) {
      delete errors.value.registration_number;
    }
  }
});

const handleRegister = async () => {
  // التحقق من الاسم (الطول فقط)
  if (!validateName()) {
    return;
  }
  
  // التحقق من البريد
  if (!validateEmail()) {
    return;
  }
  
  // التحقق من رقم السجل التجاري للشركات
  if (form.value.role === 'company') {
    if (!validateRegistrationNumber()) {
      return;
    }
  }
  
  // التحقق من تطابق كلمة المرور
  if (form.value.password !== form.value.password_confirmation) {
    alert("Passwords do not match");
    return;
  }
  
  loading.value = true;
  errors.value = {};
  nameError.value = '';
  emailError.value = '';
  
  try {
    const response = await axios.post('http://127.0.0.1:8000/api/register', form.value);
    localStorage.setItem('token', response.data.token);
    localStorage.setItem('role', response.data.role);
    
    if (response.data.role === 'student') {
      router.push('/student-dashboard');
    } else {
      router.push('/company-dashboard');
    }
  } catch (error) {
    console.error('Registration error:', error);
    
    if (error.response?.data?.errors) {
      errors.value = error.response.data.errors;
      
      // عرض رسائل محددة للتكرار
      if (errors.value.name) {
        nameError.value = errors.value.name[0];
      }
      if (errors.value.email) {
        emailError.value = errors.value.email[0];
      }
    } else if (error.response?.data?.message) {
      const message = error.response.data.message;
      
      // التحقق من رسائل التكرار
      if (message.includes('name is already taken')) {
        nameError.value = message;
      } else if (message.includes('email address is already registered')) {
        emailError.value = message;
      } else {
        alert(message);
      }
    } else {
      alert("Registration failed. Please try again.");
    }
  } finally {
    loading.value = false;
  }
};
</script>

<style scoped>
/* جميع الأنماط كما هي */
.auth-wrapper {
  background: linear-gradient(315deg, #f7f1e3 0%, #ffffff 74%);
  height: 100vh; width: 100vw; display: flex; align-items: center; justify-content: center; direction: rtl;
}
.glass-card {
  background: rgba(255, 255, 255, 0.45); backdrop-filter: blur(15px);
  border-radius: 25px; border: 1px solid rgba(255, 255, 255, 0.6);
}
.register-image {
  background-image: url('https://images.unsplash.com/photo-1497215728101-856f4ea42174?q=80&w=1470&auto=format&fit=crop');
  background-size: cover; background-position: center; border-radius: 0 25px 25px 0;
}
.image-overlay { background: rgba(141, 110, 99, 0.4); height: 100%; border-radius: 0 25px 25px 0; }
.brand-logo { font-size: 2.2rem; font-weight: bold; color: #8d6e63; }
.custom-input { background: rgba(255, 255, 255, 0.8) !important; border-radius: 12px; font-size: 0.85rem; padding: 10px; border: 1px solid #e3d1b6; }
.custom-input.is-invalid {
  border-color: #dc3545;
  background-image: none;
}
.custom-input.is-valid {
  border-color: #28a745;
}
.invalid-feedback {
  color: #dc3545;
  font-size: 0.7rem;
  margin-top: 5px;
}
.valid-feedback {
  color: #28a745;
  font-size: 0.7rem;
  margin-top: 5px;
}
.btn-auth { background-color: #a1887f; color: white; border-radius: 12px; font-weight: 600; border: none; transition: 0.3s; }
.btn-auth:hover { background-color: #8d6e63; transform: scale(1.02); }
.btn-auth:disabled {
  opacity: 0.6;
  cursor: not-allowed;
  transform: none;
}
.color-beige { color: #8d6e63; }
.x-small { font-size: 0.8rem; }
.text-muted { color: #6c757d; }
</style>