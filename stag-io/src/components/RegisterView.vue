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
                <input v-model="form.name" type="text" class="form-control custom-input" placeholder="Mohamed Ali" required>
              </div>
              <div class="col-md-6">
                <label class="form-label x-small">Email</label>
                <input 
                  v-model="form.email" 
                  type="email" 
                  class="form-control custom-input" 
                  :class="{ 'is-invalid': emailError }"
                  :placeholder="emailPlaceholder"
                  required
                >
                <div v-if="emailError" class="invalid-feedback x-small">
                  {{ emailError }}
                </div>
                <div v-if="isStudent && !emailError && form.email" class="valid-feedback x-small">
                  ✓ Valid university email
                </div>
              </div>
              <div class="col-12">
                <label class="form-label x-small">User Type</label>
                <select v-model="form.role" class="form-select custom-input" @change="onRoleChange">
                  <option value="student">Student (Looking for internship)</option>
                  <option value="company">Company (Offering internship opportunities)</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label x-small">Password</label>
                <input v-model="form.password" type="password" class="form-control custom-input" placeholder="••••••••" required>
              </div>
              <div class="col-md-6">
                <label class="form-label x-small">Confirm Password</label>
                <input v-model="form.password_confirmation" type="password" class="form-control custom-input" placeholder="••••••••" required>
              </div>

              <div class="col-12 mt-4">
                <button type="submit" class="btn btn-auth w-100 py-2 shadow-sm" :disabled="loading || !isEmailValid">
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
const form = ref({ name: '', email: '', password: '', password_confirmation: '', role: 'student' });
const emailError = ref('');

// Check if user is a student
const isStudent = computed(() => form.value.role === 'student');

// Placeholder text based on user type
const emailPlaceholder = computed(() => {
  return isStudent.value ? 'name@univ.dz' : 'company@example.com';
});

// Function to validate university email (for students only)
const validateUniversityEmail = (email) => {
  if (!email) return false;
  
  // List of allowed university email domains
  const allowedDomains = [
    '@univ.dz',
    '@usthb.dz',
    '@umc.edu.dz',
    '@univ-constantine.dz',
    '@univ-setif.dz',
    '@univ-oran.dz',
    '@univ-annaba.dz',
    '@univ-blida.dz',
    '@univ-tiziouzou.dz',
    '@univ-bejaia.dz',
    '@univ-tlemcen.dz',
    '@univ-saida.dz',
    '@univ-mascara.dz',
    '@univ-mosta.dz',
    '@univ-chlef.dz',
    '@univ-relizane.dz',
    '@univ-batna.dz',
    '@univ-khenchela.dz',
    '@univ-ouargla.dz',
    '@univ-adrar.dz',
    '@univ-ghardaia.dz',
    '@g.educa.dz',
    '@edu.dz'
  ];
  
  const emailLower = email.toLowerCase();
  return allowedDomains.some(domain => emailLower.endsWith(domain));
};

// Validate email based on user role
const validateEmailByRole = (email, role) => {
  if (!email) return false;
  
  if (role === 'student') {
    // Student: must be a university email
    return validateUniversityEmail(email);
  } else {
    // Company: any valid email format
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
  }
};

// When user type changes, re-validate email
const onRoleChange = () => {
  if (form.value.email) {
    if (!validateEmailByRole(form.value.email, form.value.role)) {
      if (form.value.role === 'student') {
        emailError.value = 'Students must use a university email address (example: name@univ.dz)';
      } else {
        emailError.value = 'Please enter a valid email address';
      }
    } else {
      emailError.value = '';
    }
  }
};

// Real-time validation while typing email
watch(() => form.value.email, (newEmail) => {
  if (newEmail && !validateEmailByRole(newEmail, form.value.role)) {
    if (form.value.role === 'student') {
      emailError.value = 'Students must use a university email address (example: name@univ.dz)';
    } else {
      emailError.value = 'Please enter a valid email address';
    }
  } else {
    emailError.value = '';
  }
});

// Check if email is valid
const isEmailValid = computed(() => {
  if (!form.value.email) return false;
  return validateEmailByRole(form.value.email, form.value.role);
});

const handleRegister = async () => {
  // Validate email based on user role
  if (!validateEmailByRole(form.value.email, form.value.role)) {
    if (form.value.role === 'student') {
      emailError.value = 'Students must use a university email address (example: name@univ.dz)';
    } else {
      emailError.value = 'Please enter a valid email address';
    }
    return;
  }
  
  loading.value = true;
  try {
    const response = await axios.post('http://127.0.0.1:8000/api/register', form.value);
    localStorage.setItem('token', response.data.token);
    localStorage.setItem('role', response.data.role);
    
    if (response.data.role === 'student') router.push('/student-dashboard');
    else router.push('/company-dashboard');
  } catch (error) {
    alert(error.response?.data?.message || "Registration failed");
  } finally {
    loading.value = false;
  }
};
</script>

<style scoped>
/* Same design as login (unchanged) */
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
</style>