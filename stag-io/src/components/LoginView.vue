<template>
  <div class="auth-wrapper">
    <div class="container d-flex align-items-center justify-content-center h-100">
      <div class="row justify-content-center w-100">
        <div class="glass-card shadow-lg animate-fade-in col-lg-8 col-xl-7 col-11 g-0">
          <div class="row g-0 h-100">
            
            <div class="col-md-6 d-none d-md-block image-section">
              <div class="image-overlay d-flex align-items-center justify-content-center p-3 text-center text-white">
                <div class="overlay-text">
                  <h4 class="fw-bold fs-5">Discover Your Future</h4>
                  <p class="x-small">Your gateway to the best internship opportunities</p>
                </div>
              </div>
            </div>

            <div class="col-md-6 auth-col login-section text-center d-flex flex-column justify-content-center p-xl-4 p-3">
              <div class="brand-logo fs-2">Stag.io</div>
              <p class="subtitle x-small mb-3">Internship Management Platform</p>
              
              <form @submit.prevent="handleLogin" class="text-start px-2">
                <div class="mb-2">
                  <label class="form-label x-small">Email</label>
                  <input 
                    v-model="form.email" 
                    type="email" 
                    class="form-control custom-input sm-input" 
                    placeholder="example@univ.dz" 
                    required
                  >
                </div>
                <div class="mb-3">
                  <label class="form-label x-small">Password</label>
                  <input 
                    v-model="form.password" 
                    type="password" 
                    class="form-control custom-input sm-input" 
                    placeholder="••••••••" 
                    required
                  >
                </div>
                
                <div class="mb-2 d-flex justify-content-between align-items-center">
                  <div class="form-check">
                    <input type="checkbox" class="form-check-input sm-check" id="rememberMe">
                    <label class="form-check-label text-muted x-small" for="rememberMe">Remember me</label>
                  </div>
                </div>

                <button type="submit" class="btn btn-auth w-100 py-1 fs-6" :disabled="loading">
                  <span v-if="loading" class="spinner-border spinner-border-sm me-1"></span>
                  <span class="x-small">{{ loading ? 'Logging in...' : 'Login' }}</span>
                </button>

                <div v-if="errorMsg" class="alert alert-danger mt-2 py-1 x-small text-center border-0">
                  {{ errorMsg }}
                </div>
              </form>

              <div class="footer-links x-small mt-3">
                <router-link to="/register" class="register-link">Create New Account</router-link>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import axios from 'axios';
import { useRouter } from 'vue-router';

const router = useRouter();
const loading = ref(false);
const errorMsg = ref('');
const form = ref({ email: '', password: '' });

const handleLogin = async () => {
  loading.value = true;
  errorMsg.value = '';
  
  try {
    const response = await axios.post('http://127.0.0.1:8000/api/login', form.value);
    
    // 1. Save token in local storage
    localStorage.setItem('token', response.data.token);
    
    // 2. Extract role and clean it
    const user = response.data.user;
    const role = (response.data.role || user.role || '').toString().toLowerCase().trim();
    localStorage.setItem('role', role);

    // 3. Smart routing based on role
    if (role === 'student') {
      router.push('/student-dashboard');
    } else if (role === 'company') {
      router.push('/company-dashboard');
    } else if (role === 'admin') {
      router.push('/admin-dashboard');
    } else {
      errorMsg.value = `Login successful, but role (${role}) is not recognized for routing.`;
    }

  } catch (error) {
    if (error.response) {
      errorMsg.value = error.response.data.message || "Invalid login credentials";
    } else {
      errorMsg.value = "Unable to connect to server. Make sure Laravel is running";
    }
  } finally {
    loading.value = false;
  }
};
</script>

<style scoped>
@import url('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');

.auth-wrapper { 
  background: linear-gradient(315deg, #f7f1e3 0%, #ffffff 74%); 
  height: 100vh; 
  width: 100vw; 
  display: flex; 
  align-items: center; 
  justify-content: center; 
  direction: rtl; 
  overflow: hidden; 
  position: absolute; 
  top: 0; 
  left: 0; 
}

.glass-card { 
  background: rgba(255, 255, 255, 0.4); 
  backdrop-filter: blur(15px); 
  border-radius: 20px; 
  border: 1px solid rgba(255, 255, 255, 0.5); 
  max-width: 700px; 
  min-height: 380px; 
  overflow: hidden; 
}

.image-section { 
  background-image: url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=1471&auto=format&fit=crop'); 
  background-size: cover; 
  background-position: center; 
  position: relative; 
}

.image-overlay { 
  position: absolute; 
  top: 0; 
  left: 0; 
  width: 100%; 
  height: 100%; 
  background: rgba(141, 110, 99, 0.3); 
}

.brand-logo { 
  font-size: 2.2rem; 
  font-weight: bold; 
  color: #8d6e63; 
}

.btn-auth { 
  background-color: #a1887f; 
  color: white; 
  border-radius: 10px; 
  font-weight: 600; 
  border: none; 
  transition: all 0.2s ease;
}

.btn-auth:hover { 
  background-color: #8d6e63; 
  transform: translateY(-2px); 
}

.btn-auth:active {
  transform: translateY(0);
}

.btn-auth:disabled {
  opacity: 0.7;
  transform: none;
}

.x-small { 
  font-size: 0.8rem !important; 
}

/* Simple link styling for Create New Account */
.register-link {
  color: #8d6e63;
  text-decoration: none;
  font-weight: 600;
  transition: all 0.2s ease;
  display: inline-block;
  padding: 4px 0;
}

.register-link:hover {
  color: #a1887f;
  text-decoration: underline;
}

.footer-links {
  text-align: center;
}

/* Improved form input styling */
.custom-input {
  border: 1px solid rgba(141, 110, 99, 0.2);
  border-radius: 8px;
  transition: all 0.2s ease;
  background: rgba(255, 255, 255, 0.9);
}

.custom-input:focus {
  border-color: #a1887f;
  box-shadow: 0 0 0 2px rgba(161, 136, 127, 0.2);
  outline: none;
}

/* Alert styling */
.alert-danger {
  background: rgba(220, 53, 69, 0.1);
  color: #dc3545;
  border-radius: 8px;
}

/* Checkbox styling */
.form-check-input:checked {
  background-color: #a1887f;
  border-color: #a1887f;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .glass-card {
    margin: 0 1rem;
  }
  
  .brand-logo {
    font-size: 1.8rem;
  }
}
</style>