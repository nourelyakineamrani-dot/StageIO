<template>
  <div class="dashboard-glitz-wrapper">
    <aside class="sidebar-glitz shadow-sm">
      <div class="brand-section mb-5 text-center">
        <h1 class="logo-glitz">Stage<span class="logo-gold">IO</span></h1>
        <div class="badge-glitz-premium">COMPANY PORTAL</div>
      </div>
      
      <div class="menus-glitz">
        <a href="#" @click.prevent="currentSection = 'dashboard'" :class="['menu-item-glitz', { active: currentSection === 'dashboard' }]">
          <ion-icon name="grid-outline"></ion-icon> <span>Overview</span>
        </a>
        <a href="#" @click.prevent="currentSection = 'offers'" :class="['menu-item-glitz', { active: currentSection === 'offers' }]">
          <ion-icon name="briefcase-outline"></ion-icon> <span>My Offers</span>
        </a>
        <a href="#" @click.prevent="currentSection = 'applicants'" :class="['menu-item-glitz', { active: currentSection === 'applicants' }]">
          <ion-icon name="document-text-outline"></ion-icon> 
          <span>Candidats</span>
          <span v-if="pendingApplicantsCount > 0" class="badge">{{ pendingApplicantsCount }}</span>
        </a>
        <a href="#" @click.prevent="currentSection = 'profile'" :class="['menu-item-glitz', { active: currentSection === 'profile' }]">
          <ion-icon name="business-outline"></ion-icon> <span>Company Profile</span>
        </a>
        
        <div class="mt-auto pt-4">
          <a href="#" @click.prevent="logout" class="menu-item-glitz text-danger logout-btn">
            <ion-icon name="log-out-outline"></ion-icon> <span>Logout</span>
          </a>
        </div>
      </div>
    </aside>

    <main class="main-content-glitz">
      
      <!-- ==================== DASHBOARD / OVERVIEW SECTION ==================== -->
      <div v-if="currentSection === 'dashboard'" class="animate-fade">
        <header class="top-bar-glitz d-flex justify-content-between align-items-center mb-5 p-4 rounded-4 shadow-sm bg-white-glass">
          <div>
            <h2 class="fw-bold text-brown mb-1">Welcome, {{ companyProfile.company_name || 'Partner' }}</h2>
            <p class="text-muted small m-0">You can manage your internship system elegantly</p>
          </div>
          <button class="btn-premium-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#internshipModal" @click="prepareAdd">
            <ion-icon name="add-circle-outline"></ion-icon> POST NEW OFFER
          </button>
        </header>

        <!-- Stats Cards -->
        <div class="row g-4 mb-5">
          <div v-for="stat in stats" :key="stat.label" class="col-md-4">
            <div class="stat-card-modern shadow-sm border-gold-soft h-100">
              <div class="stat-icon-box"><ion-icon name="analytics-outline"></ion-icon></div>
              <div>
                <span class="text-uppercase x-small fw-bold text-muted">{{ stat.label }}</span>
                <h2 class="fw-bold my-1 text-brown">{{ stat.value }}</h2>
              </div>
            </div>
          </div>
        </div>

        <!-- Recent Applications Table with Skill Matching -->
        <div class="d-flex justify-content-between align-items-center mb-3 px-2">
            <h5 class="fw-bold text-brown m-0"><ion-icon name="sparkles" class="text-gold me-2"></ion-icon> Recent Applications</h5>
            <button @click="currentSection = 'applicants'" class="btn-view-all">
              View All Applications <ion-icon name="arrow-forward-outline"></ion-icon>
            </button>
        </div>

        <div class="card border-0 shadow-sm rounded-4 bg-white-glass mb-5 p-4">
          <div class="table-responsive">
            <table class="table align-middle table-glitz">
              <thead>
                <tr>
                  <th>Student Name</th>
                  <th>Offer</th>
                  <th>Skills Match Rate</th>
                  <th>Status</th>
                  <th class="text-center">Action</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="app in applicants.slice(0, 5)" :key="app.id" class="hover-row">
                  <td class="fw-bold text-brown">{{ app.student_name }}</td>
                  <td><span class="badge-role-pill">{{ app.internship_title }}</span></td>
                  <td>
                    <div class="progress-glitz-mini" v-if="app.match_rate">
                      <div class="progress-bar-fill" :style="{ width: app.match_rate + '%' }"></div>
                      <span class="x-small">{{ app.match_rate }}%</span>
                    </div>
                    <span v-else class="text-muted small">N/A</span>
                  </td>
                  <td><span :class="['status-pill', app.status?.toLowerCase()]">{{ app.status }}</span></td>
                  <td class="text-center">
                    <div class="d-flex gap-2 justify-content-center">
                      <button @click="viewProfile(app)" class="btn-action-circle shadow-sm" title="View Details">
                        <ion-icon name="eye-outline"></ion-icon>
                      </button>
                      <button 
                        v-if="app.is_validated && app.convention_url" 
                        @click="downloadConvention(app.id)" 
                        class="btn-action-circle btn-download-convention" 
                        title="Download Convention">
                        <ion-icon name="download-outline"></ion-icon>
                      </button>
                    </div>
                  </td>
                </tr>
                <tr v-if="applicants.slice(0, 5).length === 0">
                  <td colspan="5" class="text-center text-muted py-4">No applications yet</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ==================== APPLICANTS SECTION ==================== -->
      <div v-if="currentSection === 'applicants'" class="animate-fade">
         <div class="d-flex justify-content-between align-items-center mb-4">
           <h3 class="fw-bold text-brown mb-0">All Applications</h3>
         </div>
         <div class="card border-0 shadow-sm rounded-4 bg-white-glass p-4">
            <table class="table align-middle table-glitz">
                <thead>
                  <tr>
                    <th>Student</th>
                    <th>Training</th>
                    <th>Skills Match Rate</th>
                    <th>Status</th>
                    <th class="text-center">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="app in applicants" :key="app.id">
                    <td class="fw-bold text-brown">{{ app.student_name }}</td>
                    <td>{{ app.internship_title }}</td>
                    <td>
                      <div class="progress-glitz-mini" v-if="app.match_rate">
                        <div class="progress-bar-fill" :style="{ width: app.match_rate + '%' }"></div>
                        <span class="x-small">{{ app.match_rate }}%</span>
                      </div>
                    </td>
                    <td><span :class="['status-pill', app.status?.toLowerCase()]">{{ app.status }}</span></td>
                    <td class="text-center">
                      <div class="d-flex gap-2 justify-content-center">
                        <button @click="viewProfile(app)" class="btn-action-circle" title="View Details">
                          <ion-icon name="eye-outline"></ion-icon>
                        </button>
                        <button 
                          v-if="app.is_validated && app.convention_url" 
                          @click="downloadConvention(app.id)" 
                          class="btn-action-circle btn-download-convention" 
                          title="Download Convention">
                          <ion-icon name="download-outline"></ion-icon>
                        </button>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
         </div>
      </div>

      <!-- ==================== MY OFFERS SECTION ==================== -->
      <div v-if="currentSection === 'offers'" class="animate-fade">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h3 class="fw-bold text-brown mb-0">Manage Your Offers</h3>
          <button class="btn-premium-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#internshipModal" @click="prepareAdd">
            <ion-icon name="add-circle-outline"></ion-icon> POST NEW OFFER
          </button>
        </div>
        <div class="offers-grid">
          <div v-for="offer in myOffers" :key="offer.id" class="offer-card-modern shadow-sm bg-white-glass">
            <div class="offer-icon-box shadow-sm">{{ offer.internship_type?.charAt(0) }}</div>
            <div class="mt-4">
              <h6 class="fw-bold text-brown">{{ offer.title }}</h6>
              <div class="d-flex flex-column gap-1 mb-3 text-muted x-small">
                 <span><ion-icon name="location-outline"></ion-icon> {{ offer.wilaya }}</span>
                 <span class="text-gold fw-bold"><ion-icon name="calendar-outline"></ion-icon> {{ offer.start_date }} - {{ offer.end_date }}</span>
              </div>
              <div class="d-flex gap-2">
                <button class="btn-pill-premium-outline flex-grow-1" data-bs-toggle="modal" data-bs-target="#internshipModal" @click="prepareEdit(offer)">Edit</button>
                <button class="btn-pill-danger-soft px-3" @click="deleteOffer(offer.id)"><ion-icon name="trash-outline"></ion-icon></button>
              </div>
            </div>
          </div>
          <div v-if="myOffers.length === 0" class="text-center text-muted py-5">
            No offers created yet. Click "POST NEW OFFER" to get started.
          </div>
        </div>
      </div>

      <!-- ==================== COMPANY PROFILE SECTION ==================== -->
      <div v-if="currentSection === 'profile'" class="animate-fade">
        <h3 class="fw-bold text-brown mb-4">Company Profile</h3>
        <div class="card border-0 shadow-sm rounded-4 bg-white-glass p-5">
           <form @submit.prevent="updateProfile" enctype="multipart/form-data">
              <div class="row g-4">
                 <div class="col-12 text-center mb-3">
                    <div class="logo-upload-container">
                       <div class="logo-preview" v-if="companyProfile.logo_url">
                          <img :src="companyProfile.logo_url" class="company-logo-preview" alt="Company Logo">
                          <button v-if="isEditModeProfile" type="button" class="remove-logo-btn" @click="removeLogo">×</button>
                       </div>
                       <div v-else class="logo-placeholder">
                          <ion-icon name="business-outline" style="font-size: 36px;"></ion-icon>
                          <span>Company Logo</span>
                       </div>
                       <label v-if="isEditModeProfile" class="upload-logo-btn">
                          <ion-icon name="cloud-upload-outline"></ion-icon> {{ companyProfile.logo_url ? 'Change Logo' : 'Upload Logo' }}
                          <input type="file" @change="onLogoChange" accept="image/*" style="display: none;">
                       </label>
                    </div>
                 </div>
                 
                 <div class="col-md-6">
                    <label class="form-label-custom">Company Name</label>
                    <input v-model="companyProfile.company_name" type="text" class="form-control input-pill" :disabled="!isEditModeProfile" required>
                 </div>
                 <div class="col-md-6">
                    <label class="form-label-custom">Location</label>
                    <input v-model="companyProfile.location" type="text" class="form-control input-pill" :disabled="!isEditModeProfile">
                 </div>
                 <div class="col-12">
                    <label class="form-label-custom">Company Description</label>
                    <textarea v-model="companyProfile.description" class="form-control input-pill-text" rows="4" :disabled="!isEditModeProfile"></textarea>
                 </div>
                 <div class="col-md-6">
                    <label class="form-label-custom">Website</label>
                    <input v-model="companyProfile.website" type="url" class="form-control input-pill" :disabled="!isEditModeProfile">
                 </div>
                 <div class="col-12 pt-3 d-flex gap-3">
                    <button v-if="!isEditModeProfile" type="button" class="btn-premium-pill px-5 py-3" @click="enableEditMode">
                       <ion-icon name="create-outline"></ion-icon> Modify Profile
                    </button>
                    <button v-if="isEditModeProfile" type="submit" class="btn-premium-pill px-5 py-3" :disabled="saving">
                       {{ saving ? 'Saving...' : 'Save Changes' }}
                    </button>
                    <button v-if="isEditModeProfile" type="button" class="btn-outline-gold px-5 py-3" @click="cancelEditMode">
                       Cancel
                    </button>
                 </div>
              </div>
           </form>
        </div>
      </div>
    </main>

    <!-- Add/Edit Offer Modal -->
    <div class="modal fade" id="internshipModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-modal-glitz shadow-lg">
          <div class="modal-header border-0 p-4">
            <h5 class="fw-bold text-brown m-0">{{ isEditMode ? 'Edit Offer' : 'Add New Offer' }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <form @submit.prevent="handleSubmit">
            <div class="modal-body p-4 pt-0">
              <div class="row g-3">
                <div class="col-12"><label class="form-label-custom">Offer Title</label><input v-model="form.title" type="text" class="form-control input-pill" required></div>
                <div class="col-md-6">
                  <label class="form-label-custom">Internship Type</label>
                  <select v-model="form.internship_type" class="form-select input-pill" required>
                    <option value="Programming">Programming</option>
                    <option value="Design">Design</option>
                    <option value="Marketing">Marketing</option>
                  </select>
                </div>
                <div class="col-md-6"><label class="form-label-custom">Wilaya</label><input v-model="form.wilaya" type="text" class="form-control input-pill" required></div>
                <div class="col-md-6"><label class="form-label-custom">Start Date</label><input v-model="form.start_date" type="date" class="form-control input-pill" required></div>
                <div class="col-md-6"><label class="form-label-custom">End Date</label><input v-model="form.end_date" type="date" class="form-control input-pill" required></div>
                
                <div class="col-12">
                   <label class="form-label-custom">Required Skills</label>
                   <div class="skills-selector-box">
                      <div v-for="skill in allSkills" :key="skill.id" class="skill-checkbox">
                        <input type="checkbox" :id="'sk-'+skill.id" :value="skill.id" v-model="form.skills">
                        <label :for="'sk-'+skill.id">{{ skill.name }}</label>
                      </div>
                   </div>
                </div>

                <div class="col-12"><label class="form-label-custom">Offer Description</label><textarea v-model="form.description" class="form-control input-pill-text" rows="3" required></textarea></div>
              </div>
            </div>
            <div class="modal-footer border-0 p-4">
              <button type="submit" class="btn-premium-pill w-100 py-3">{{ isEditMode ? 'Update' : 'Add' }} Offer</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Student Details Window (CV) -->
    <div v-if="selectedStudent" class="profile-overlay-custom" @click.self="selectedStudent = null">
      <div class="cv-full-modal animate-slide-up">
        <div class="cv-full-header">
          <div class="cv-full-header-info">
            <div class="cv-full-avatar">
              {{ selectedStudent.student_name?.charAt(0) || '?' }}
            </div>
            <div>
              <h2 class="cv-full-name">{{ selectedStudent.student_name }}</h2>
              <p class="cv-full-email">{{ selectedStudent.student_email }}</p>
            </div>
          </div>
          <button @click="selectedStudent = null" class="cv-full-close">
            <ion-icon name="close-outline"></ion-icon>
          </button>
        </div>

        <div class="cv-full-body">
          <div class="cv-full-two-columns">
            <!-- Left Column: Profile Picture and Information -->
            <div class="cv-left-pane-custom">
              <div class="profile-card-custom">
                <div class="image-container-custom">
                  <img v-if="selectedStudent.cv_url && !isPDFFile(selectedStudent.cv_url)" :src="selectedStudent.cv_url" class="profile-img-custom">
                  <div v-else-if="isPDFFile(selectedStudent.cv_url)" class="pdf-icon-custom">
                    <ion-icon name="document-text"></ion-icon>
                    <span class="pdf-label-custom">CV.pdf</span>
                  </div>
                  <div v-else class="img-placeholder-custom">
                    <ion-icon name="camera-outline"></ion-icon>
                  </div>
                </div>
                <h2 class="user-name-custom">{{ selectedStudent.student_name }}</h2>
                <p class="user-major-custom">{{ selectedStudent.student_speciality || 'Major / Speciality' }}</p>
              </div>

              <div class="contact-section-custom">
                <h3 class="section-label-custom">Contact Info</h3>
                <div class="input-item-custom">
                  <ion-icon name="call-outline"></ion-icon>
                  <span>{{ selectedStudent.student_phone || 'Not available' }}</span>
                </div>
                <div class="input-item-custom">
                  <ion-icon name="logo-github"></ion-icon>
                  <a :href="selectedStudent.student_github" target="_blank" v-if="selectedStudent.student_github">{{ selectedStudent.student_github }}</a>
                  <span v-else>Not available</span>
                </div>
                <div class="input-item-custom">
                  <ion-icon name="link-outline"></ion-icon>
                  <a :href="selectedStudent.student_portfolio" target="_blank" v-if="selectedStudent.student_portfolio">{{ selectedStudent.student_portfolio }}</a>
                  <span v-else>Not available</span>
                </div>
              </div>

              <div class="skills-section-custom">
                <h3 class="section-label-custom">Top Skills</h3>
                <div class="skills-list-custom">
                  <span v-for="skill in selectedStudent.student_all_skills" :key="skill.id" class="skill-tag-custom">
                    {{ skill.name }}
                  </span>
                  <span v-if="!selectedStudent.student_all_skills?.length" class="no-skills-custom">No skills added</span>
                </div>
              </div>
            </div>

            <!-- Right Column: Education and Projects -->
            <div class="cv-right-pane-custom">
              <div class="content-block-custom">
                <h3 class="block-title-custom">
                  <ion-icon name="school-outline"></ion-icon> 
                  Education & Background
                </h3>
                <div class="edu-card-custom">
                  <div class="row g-3">
                    <div class="col-12">
                      <label class="field-label-custom">University</label>
                      <div class="edu-value">{{ selectedStudent.student_university || 'Not specified' }}</div>
                    </div>
                    <div class="col-md-6">
                      <label class="field-label-custom">Speciality</label>
                      <div class="edu-value">{{ selectedStudent.student_speciality || 'Not specified' }}</div>
                    </div>
                    <div class="col-md-6">
                      <label class="field-label-custom">Level / Year</label>
                      <div class="edu-value">{{ selectedStudent.student_level || 'Not specified' }}</div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="content-block-custom mt-4">
                <h3 class="block-title-custom">
                  <ion-icon name="ribbon-outline"></ion-icon> 
                  Certifications & Projects
                </h3>
                <p class="text-muted-custom small">Academic projects, certifications, or achievements</p>
                <div class="projects-content-custom">
                  <p v-if="selectedStudent.projects && selectedStudent.projects !== ''">{{ selectedStudent.projects }}</p>
                  <p v-else class="no-data-custom">No projects or certifications added</p>
                </div>
              </div>

              <!-- Skills Match Rate -->
              <div class="content-block-custom mt-4" v-if="selectedStudent.match_rate">
                <h3 class="block-title-custom">
                  <ion-icon name="analytics-outline"></ion-icon> 
                  Skills Match
                </h3>
                <div class="match-rate-custom">
                  <div class="match-percentage-custom">
                    <span class="match-value-custom">{{ selectedStudent.match_rate }}%</span>
                    <span class="match-label-custom">Match rate with required skills</span>
                  </div>
                  <div class="match-progress-custom">
                    <div class="match-progress-fill-custom" :style="{ width: selectedStudent.match_rate + '%' }"></div>
                  </div>
                </div>
              </div>

              <!-- Matched Skills -->
              <div class="content-block-custom mt-4" v-if="selectedStudent.matched_skills?.length">
                <h3 class="block-title-custom">
                  <ion-icon name="checkmark-circle-outline"></ion-icon> 
                  Matched Skills
                </h3>
                <div class="skills-list-custom">
                  <span v-for="skill in selectedStudent.matched_skills" :key="skill.id" class="skill-tag-custom matched">
                    {{ skill.name }}
                  </span>
                </div>
              </div>

              <!-- Required Skills for Offer -->
              <div class="content-block-custom mt-4" v-if="selectedStudent.offer_required_skills?.length">
                <h3 class="block-title-custom">
                  <ion-icon name="briefcase-outline"></ion-icon> 
                  Required Skills for Offer
                </h3>
                <div class="skills-list-custom">
                  <span v-for="skill in selectedStudent.offer_required_skills" :key="skill.id" class="skill-tag-custom required">
                    {{ skill.name }}
                  </span>
                </div>
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="cv-actions-custom">
            <button @click="updateStatus(selectedStudent.id, 'accepted')" class="cv-btn-accept-custom" :disabled="selectedStudent.status === 'accepted'">
              <ion-icon name="checkmark-outline"></ion-icon> Accept Student
            </button>
            <button @click="updateStatus(selectedStudent.id, 'rejected')" class="cv-btn-reject-custom" :disabled="selectedStudent.status === 'rejected'">
              <ion-icon name="close-outline"></ion-icon> Reject Student
            </button>
            <button 
              v-if="selectedStudent.is_validated && selectedStudent.convention_url" 
              @click="downloadConvention(selectedStudent.id)" 
              class="cv-btn-download-custom">
              <ion-icon name="document-text-outline"></ion-icon> Download Convention
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted, onUnmounted, computed } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';

const currentSection = ref('dashboard');
const router = useRouter();
const apiBase = 'http://127.0.0.1:8000/api';

const stats = ref([]);
const applicants = ref([]);
const myOffers = ref([]);
const allSkills = ref([]);
const companyProfile = ref({});
const selectedStudent = ref(null);
const isEditMode = ref(false);
const isEditModeProfile = ref(false);
const currentOfferId = ref(null);
const saving = ref(false);
const logoFile = ref(null);

// إضافة هذه المتغيرات الجديدة للتحكم في التحديث
let refreshInterval = null;

const pendingApplicantsCount = computed(() => {
  return applicants.value.filter(app => app.status === 'pending').length;
});

const form = reactive({ 
  title: '', 
  internship_type: 'Programming', 
  description: '', 
  wilaya: '', 
  start_date: '', 
  end_date: '', 
  skills: [] 
});

const getHeaders = () => ({ 
    headers: { 
        Authorization: `Bearer ${localStorage.getItem('token')}`
    } 
});

const isPDFFile = (url) => {
  if (!url) return false;
  return url.toLowerCase().endsWith('.pdf');
};

const fetchData = async () => {
  // لا تقم بتحديث البيانات أثناء تحرير البروفايل
  if (isEditModeProfile.value) {
    console.log('Skipping auto-refresh while editing profile');
    return;
  }
  
  try {
    const token = localStorage.getItem('token');
    if (!token) {
      router.push('/');
      return;
    }
    
    const config = { headers: { Authorization: `Bearer ${token}` } };
    
    const [s, a, o, sk, pr] = await Promise.all([
      axios.get(`${apiBase}/company/stats`, config),
      axios.get(`${apiBase}/company/applicants`, config),
      axios.get(`${apiBase}/company/offers`, config),
      axios.get(`${apiBase}/skills`, config),
      axios.get(`${apiBase}/company/profile`, config)
    ]);
    stats.value = s.data;
    applicants.value = a.data;
    myOffers.value = o.data;
    allSkills.value = sk.data;
    
    // فقط قم بتحديث البروفايل إذا لم نكن في وضع التحرير
    if (!isEditModeProfile.value) {
      companyProfile.value = pr.data;
    }
    
    console.log('Applicants loaded:', applicants.value.length);
  } catch (err) { 
    console.error("Error:", err);
    if (err.response?.status === 401) {
      localStorage.clear();
      router.push('/');
    }
  }
};

onMounted(() => {
  fetchData();
  // تحديث كل 10 ثواني
  refreshInterval = setInterval(() => {
    fetchData();
  }, 10000);
});

onUnmounted(() => {
  if (refreshInterval) {
    clearInterval(refreshInterval);
  }
});

const onLogoChange = (event) => {
  const file = event.target.files[0];
  if (file) {
    logoFile.value = file;
    const reader = new FileReader();
    reader.onload = (e) => {
      companyProfile.value.logo_url = e.target.result;
    };
    reader.readAsDataURL(file);
  }
};

const removeLogo = () => {
  logoFile.value = null;
  companyProfile.value.logo_url = null;
  companyProfile.value.logo = null;
};

const enableEditMode = () => {
  isEditModeProfile.value = true;
  console.log('Edit mode enabled - auto-refresh stopped');
};

const cancelEditMode = () => {
  isEditModeProfile.value = false;
  // إعادة تحميل البيانات الأصلية
  fetchData();
  console.log('Edit mode cancelled - auto-refresh resumed');
};

const updateProfile = async () => {
  saving.value = true;
  try {
    const formData = new FormData();
    formData.append('company_name', companyProfile.value.company_name || '');
    formData.append('description', companyProfile.value.description || '');
    formData.append('website', companyProfile.value.website || '');
    formData.append('location', companyProfile.value.location || '');
    
    if (logoFile.value) {
      formData.append('logo', logoFile.value);
    }
    
    const token = localStorage.getItem('token');
    const response = await axios.post(`${apiBase}/company/profile`, formData, {
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'multipart/form-data'
      }
    });
    
    if (response.data.profile) {
      companyProfile.value = response.data.profile;
    }
    
    alert("Data saved successfully!");
    isEditModeProfile.value = false;
    
    // إعادة تحميل جميع البيانات بعد الحفظ
    await fetchData();
    console.log('Profile saved - auto-refresh resumed');
    
  } catch (err) { 
    console.error(err);
    alert("Error saving data: " + (err.response?.data?.message || err.message));
  } finally {
    saving.value = false;
  }
};

const viewProfile = (app) => { 
  selectedStudent.value = app; 
};

const updateStatus = async (id, status) => {
  try {
    await axios.post(`${apiBase}/company/applications/${id}/status`, { status }, getHeaders());
    await fetchData(); 
    selectedStudent.value = null;
    alert(`Student ${status === 'accepted' ? 'accepted' : 'rejected'} successfully`);
  } catch (err) { 
    console.error("Error updating status:", err);
    console.error("Error response:", err.response?.data);
    alert("Error updating status: " + (err.response?.data?.message || err.message));
  }
};

const downloadConvention = async (applicationId) => {
  try {
    const token = localStorage.getItem('token');
    if (!token) {
      alert('Session expired. Please login again.');
      router.push('/');
      return;
    }
    
    console.log('Downloading convention for application:', applicationId);
    
    const response = await fetch(`http://127.0.0.1:8000/api/company/download-convention/${applicationId}`, {
      method: 'GET',
      headers: { 
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/pdf'
      }
    });
    
    if (!response.ok) {
      const contentType = response.headers.get('content-type');
      if (contentType && contentType.includes('application/json')) {
        const errorData = await response.json();
        throw new Error(errorData.message || 'Download failed');
      } else {
        const errorText = await response.text();
        console.error('Error response:', errorText.substring(0, 200));
        throw new Error(`Server error: ${response.status}`);
      }
    }
    
    const blob = await response.blob();
    const url = window.URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `convention_stage.pdf`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    window.URL.revokeObjectURL(url);
    console.log('Download successful');
    
  } catch (error) {
    console.error('Error downloading convention:', error);
    alert('Error downloading convention: ' + error.message);
  }
};

const prepareAdd = () => {
  isEditMode.value = false;
  currentOfferId.value = null;
  Object.assign(form, { 
    title: '', 
    internship_type: 'Programming', 
    description: '', 
    wilaya: '', 
    start_date: '', 
    end_date: '', 
    skills: [] 
  });
};

const prepareEdit = (offer) => {
  isEditMode.value = true;
  currentOfferId.value = offer.id;
  Object.assign(form, { 
    title: offer.title, 
    internship_type: offer.internship_type, 
    description: offer.description, 
    wilaya: offer.wilaya, 
    start_date: offer.start_date, 
    end_date: offer.end_date, 
    skills: offer.skills ? offer.skills.map(s => s.id) : [] 
  });
};

const handleSubmit = async () => {
  try {
    if (isEditMode.value) {
      await axios.put(`${apiBase}/company/offers/${currentOfferId.value}`, form, getHeaders());
    } else {
      await axios.post(`${apiBase}/company/offers`, form, getHeaders());
    }
    
    try {
      const modalElement = document.getElementById('internshipModal');
      if (modalElement) {
        const modal = bootstrap.Modal.getInstance(modalElement);
        if (modal) modal.hide();
      }
    } catch (modalErr) {
      console.log("Modal close error:", modalErr);
    }
    
    await fetchData();
    alert(isEditMode.value ? "Offer updated successfully!" : "Offer created successfully!");
  } catch (err) { 
    console.error("Save error:", err);
    if (err.response?.status === 422) {
      alert("Validation error: " + JSON.stringify(err.response.data.errors));
    } else if (err.response?.data?.message) {
      alert("Error: " + err.response.data.message);
    } else {
      alert("Error saving offer. Check console for details.");
    }
  }
};

const deleteOffer = async (id) => {
  if (confirm("Are you sure you want to delete this offer?")) {
    try {
      await axios.delete(`${apiBase}/company/offers/${id}`, getHeaders());
      await fetchData();
      alert("Offer deleted successfully!");
    } catch (err) {
      console.error("Delete error:", err);
      alert("Error deleting offer: " + (err.response?.data?.message || err.message));
    }
  }
};

const logout = () => { 
  localStorage.clear(); 
  router.push('/'); 
};
</script>

<style scoped>
.skills-selector-box {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
  gap: 10px;
  background: #fdfaf5;
  padding: 15px;
  border-radius: 20px;
  max-height: 180px;
  overflow-y: auto;
  border: 1px solid #f3eee1;
}

.skill-checkbox { display: flex; align-items: center; gap: 8px; font-size: 0.85rem; color: #5a513d; font-weight: 600; }

.progress-glitz-mini { width: 100%; height: 6px; background: #f3eee1; border-radius: 10px; position: relative; margin-top: 5px; }
.progress-bar-fill { height: 100%; background: #c5a059; border-radius: 10px; }

.dashboard-glitz-wrapper {
  display: flex; height: 100vh; width: 100vw; background-color: #fdfaf5;
  font-family: 'Inter', 'Segoe UI', sans-serif; position: absolute; top: 0; left: 0; overflow: hidden;
}
.sidebar-glitz {
  width: 280px; background: white; padding: 2rem 1.5rem;
  border-right: 1px solid #f3eee1; display: flex; flex-direction: column;
}
.logo-glitz { color: #5a513d; font-weight: 800; font-size: 1.6rem; }
.logo-gold { color: #c5a059; }
.badge-glitz-premium { background: #5a513d; color: white; padding: 4px 12px; border-radius: 50px; font-size: 0.6rem; font-weight: 700; display: inline-block; }

.menu-item-glitz {
  display: flex; align-items: center; gap: 12px; color: #a0957f; text-decoration: none;
  padding: 12px 16px; border-radius: 12px; font-weight: 600; transition: 0.3s; margin-bottom: 5px;
  position: relative;
}
.menu-item-glitz.active { background: #fdfaf5; color: #5a513d; }
.menu-item-glitz:hover:not(.logout-btn) { background: #fdfaf5; color: #5a513d; }

.badge {
  background: #c5a059;
  color: white;
  border-radius: 50px;
  min-width: 22px;
  height: 22px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 0.7rem;
  font-weight: 700;
  margin-left: auto;
  padding: 0 6px;
}

.btn-outline-gold {
  background: transparent;
  border: 1.5px solid #5a513d;
  color: #5a513d;
  padding: 10px 20px;
  border-radius: 50px;
  font-weight: 600;
  transition: 0.3s;
  cursor: pointer;
}
.btn-outline-gold:hover {
  background: #5a513d;
  color: white;
}

.main-content-glitz { flex: 1; padding: 2rem; overflow-y: auto; }
.bg-white-glass { background: white; border-radius: 20px; border: 1px solid #f3eee1; }

.btn-view-all {
  background: none; border: none; color: #5a513d; font-weight: 600; font-size: 0.8rem;
  display: flex; align-items: center; gap: 5px; transition: 0.2s;
}
.btn-view-all:hover { color: #c5a059; transform: translateX(3px); }

.btn-premium-pill { background: #5a513d; color: white; border: none; padding: 10px 20px; border-radius: 50px; font-weight: 600; transition: 0.3s; display: flex; align-items: center; gap: 8px; cursor: pointer; }
.btn-premium-pill:hover { background: #c5a059; transform: translateY(-2px); }

.btn-pill-premium-outline { background: transparent; border: 1.5px solid #5a513d; color: #5a513d; padding: 8px 15px; border-radius: 50px; font-weight: 600; }
.btn-pill-premium-outline:hover { background: #5a513d; color: white; }

.btn-pill-danger-soft { background: #fff5f5; color: #e53e3e; border: none; border-radius: 50px; padding: 8px 12px; cursor: pointer; }
.btn-pill-danger-soft:hover { background: #ffe5e5; }

.stat-card-modern { 
  background: white; padding: 1.5rem; border-radius: 20px; 
  display: flex; align-items: center; gap: 15px; 
  min-height: 100px;
  border: 1px solid #f3eee1;
}
.border-gold-soft { border-bottom: 3px solid #c5a059 !important; }
.stat-icon-box { width: 50px; height: 50px; background: #fdfaf5; color: #5a513d; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }

.table-glitz th { font-size: 0.7rem; color: #a0957f; text-transform: uppercase; padding: 15px; border: none; background: #fefdf9; }
.status-pill { padding: 4px 10px; border-radius: 50px; font-size: 0.65rem; font-weight: 700; text-transform: uppercase; }
.status-pill.accepted { background: #e8f5e9; color: #2e7d32; }
.status-pill.pending { background: #fef8e7; color: #c5a059; }
.status-pill.rejected { background: #ffebee; color: #e53e3e; }
.badge-role-pill { background: #fdfaf5; padding: 4px 10px; border-radius: 50px; font-size: 0.7rem; font-weight: 600; color: #5a513d; border: 1px solid #f3eee1; }
.btn-action-circle { width: 32px; height: 32px; border-radius: 50%; border: none; background: #fdfaf5; color: #5a513d; cursor: pointer; transition: 0.2s; }
.btn-action-circle:hover { background: #c5a059; color: white; }

/* Download Convention Button Style */
.btn-download-convention {
  background: #2e7d32 !important;
  color: white !important;
}
.btn-download-convention:hover {
  background: #1b5e20 !important;
  transform: translateY(-2px);
}

.offers-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; }
.offer-card-modern { padding: 1.5rem; border-radius: 20px; border: 1px solid #f3eee1; background: white; transition: 0.2s; }
.offer-card-modern:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,0.04); border-color: #c5a059; }
.offer-icon-box { width: 40px; height: 40px; background: #5a513d; color: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: bold; }

.profile-overlay-custom { position: fixed; inset: 0; background: rgba(90, 81, 61, 0.4); backdrop-filter: blur(5px); z-index: 2000; display: flex; align-items: center; justify-content: center; }

.rounded-modal-glitz { border-radius: 24px !important; }
.form-label-custom { font-size: 0.7rem; font-weight: 700; color: #a0957f; text-transform: uppercase; }
.input-pill { border-radius: 50px; border: 1.5px solid #f3eee1; padding: 10px 20px; }
.input-pill:focus { border-color: #c5a059; outline: none; }
.input-pill:disabled { background: #fefdf9; color: #a0957f; cursor: not-allowed; }
.input-pill-text { border-radius: 16px; border: 1.5px solid #f3eee1; padding: 15px; }
.input-pill-text:focus { border-color: #c5a059; outline: none; }
.input-pill-text:disabled { background: #fefdf9; color: #a0957f; cursor: not-allowed; }

@keyframes slideIn { from { transform: translateY(40px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
.animate-fade { animation: fadeIn 0.4s ease-in; }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

.text-brown { color: #5a513d; }
.text-gold { color: #c5a059; }
.text-success { color: #2e7d32; }

/* Company Logo Styles - SMALLER LOGO */
.logo-upload-container {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 10px;
}

.company-logo-preview {
  width: 80px;
  height: 80px;
  object-fit: cover;
  border-radius: 50%;
  border: 2px solid #f3eee1;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.logo-placeholder {
  width: 80px;
  height: 80px;
  background: #fdfaf5;
  border-radius: 50%;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  border: 2px solid #f3eee1;
  color: #a0957f;
  font-size: 12px;
}

.logo-placeholder ion-icon {
  font-size: 28px !important;
  margin-bottom: 4px;
}

.remove-logo-btn {
  position: absolute;
  top: -8px;
  right: -8px;
  width: 24px;
  height: 24px;
  background: #e53e3e;
  color: white;
  border: none;
  border-radius: 50%;
  font-size: 16px;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: 0.2s;
}

.remove-logo-btn:hover {
  background: #c53030;
  transform: scale(1.05);
}

.logo-preview {
  position: relative;
  display: inline-block;
}

.upload-logo-btn {
  background: #fdfaf5;
  border: 1px solid #f3eee1;
  padding: 6px 16px;
  border-radius: 50px;
  font-size: 12px;
  color: #5a513d;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  transition: 0.2s;
}

.upload-logo-btn:hover {
  background: #f3eee1;
}

/* ==================== Student CV Display Styles ==================== */
.cv-full-modal {
  background: white;
  width: 1100px;
  max-width: 95vw;
  max-height: 90vh;
  border-radius: 24px;
  overflow-y: auto;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

.cv-full-header {
  background: white;
  padding: 1.5rem 2rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid #f3eee1;
  position: sticky;
  top: 0;
  z-index: 10;
}

.cv-full-header-info {
  display: flex;
  align-items: center;
  gap: 15px;
}

.cv-full-avatar {
  width: 60px;
  height: 60px;
  background: #fdfaf5;
  color: #5a513d;
  font-size: 1.8rem;
  font-weight: bold;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 2px solid #f3eee1;
}

.cv-full-name {
  font-size: 1.3rem;
  font-weight: 700;
  color: #5a513d;
  margin: 0;
}

.cv-full-email {
  font-size: 0.8rem;
  color: #a0957f;
  margin: 0;
}

.cv-full-close {
  background: #fdfaf5;
  border: none;
  color: #5a513d;
  font-size: 1.5rem;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.3s;
}

.cv-full-close:hover {
  background: #f3eee1;
}

.cv-full-body {
  padding: 2rem;
}

.cv-full-two-columns {
  display: grid;
  grid-template-columns: 340px 1fr;
  gap: 2rem;
}

/* Left Column */
.cv-left-pane-custom {
  background: white;
  border-radius: 20px;
  padding: 1.5rem;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
  height: fit-content;
  border: 1px solid #f3eee1;
}

.profile-card-custom {
  text-align: center;
  margin-bottom: 1.5rem;
}

.image-container-custom {
  width: 120px;
  height: 120px;
  background: #fdfaf5;
  border: 2px solid #f3eee1;
  border-radius: 50%;
  margin: 0 auto 1rem;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
}

.profile-img-custom {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.pdf-icon-custom {
  text-align: center;
  color: #c5a059;
}

.pdf-icon-custom ion-icon {
  font-size: 48px;
}

.pdf-label-custom {
  display: block;
  font-size: 11px;
  color: #a0957f;
}

.img-placeholder-custom ion-icon {
  font-size: 48px;
  color: #c5a059;
}

.user-name-custom {
  font-size: 1.2rem;
  color: #5a513d;
  font-weight: 800;
  margin-bottom: 5px;
}

.user-major-custom {
  font-size: 0.75rem;
  color: #c5a059;
  font-weight: 600;
  text-transform: uppercase;
}

.section-label-custom {
  font-size: 0.65rem;
  color: #c5a059;
  text-transform: uppercase;
  letter-spacing: 1px;
  margin-bottom: 0.8rem;
  border-bottom: 1px solid #f3eee1;
  padding-bottom: 8px;
}

.contact-section-custom, .skills-section-custom {
  margin-bottom: 1.5rem;
}

.input-item-custom {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 10px;
  color: #5a513d;
  padding: 6px 0;
  border-bottom: 1px solid #f3eee1;
}

.input-item-custom ion-icon {
  font-size: 1rem;
  color: #c5a059;
}

.input-item-custom a {
  color: #5a513d;
  text-decoration: none;
  font-size: 0.8rem;
  overflow: hidden;
  text-overflow: ellipsis;
}

.input-item-custom a:hover {
  color: #c5a059;
}

/* Right Column */
.cv-right-pane-custom {
  flex: 1;
}

.content-block-custom {
  background: white;
  border-radius: 20px;
  padding: 1.5rem;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
  border: 1px solid #f3eee1;
}

.block-title-custom {
  font-size: 1rem;
  color: #5a513d;
  font-weight: 700;
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 1rem;
}

.block-title-custom ion-icon {
  font-size: 1.2rem;
  color: #c5a059;
}

.edu-card-custom {
  margin-bottom: 0;
}

.field-label-custom {
  font-size: 0.65rem;
  color: #a0957f;
  margin-bottom: 5px;
  display: block;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.edu-value {
  font-size: 0.85rem;
  color: #333;
  padding: 6px 0;
  border-bottom: 1px solid #f3eee1;
}

.projects-content-custom {
  background: #fdfaf5;
  padding: 12px;
  border-radius: 12px;
  border: 1px solid #f3eee1;
  font-size: 0.8rem;
  line-height: 1.5;
  white-space: pre-wrap;
  color: #5a513d;
}

.skills-list-custom {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.skill-tag-custom {
  background: #fdfaf5;
  color: #5a513d;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 0.75rem;
  border: 1px solid #f3eee1;
}

.skill-tag-custom.matched {
  background: #e8f5e9;
  color: #2e7d32;
  border: 1px solid #a5d6a7;
}

.skill-tag-custom.required {
  background: #fff3e0;
  color: #e65100;
  border: 1px solid #ffcc80;
}

.no-skills-custom, .no-data-custom {
  color: #a0957f;
  font-size: 0.8rem;
}

/* Match Rate */
.match-rate-custom {
  background: #fdfaf5;
  border-radius: 16px;
  padding: 0.8rem;
  text-align: center;
  border: 1px solid #f3eee1;
}

.match-percentage-custom {
  display: flex;
  align-items: baseline;
  justify-content: center;
  gap: 8px;
  margin-bottom: 8px;
}

.match-value-custom {
  font-size: 1.6rem;
  font-weight: bold;
  color: #2e7d32;
}

.match-label-custom {
  font-size: 0.7rem;
  color: #a0957f;
}

.match-progress-custom {
  height: 6px;
  background: #f3eee1;
  border-radius: 10px;
  overflow: hidden;
}

.match-progress-fill-custom {
  height: 100%;
  background: #2e7d32;
  border-radius: 10px;
  transition: width 0.5s ease;
}

/* Action Buttons */
.cv-actions-custom {
  display: flex;
  gap: 12px;
  margin-top: 1.5rem;
  padding-top: 1rem;
  border-top: 1px solid #f3eee1;
}

.cv-btn-accept-custom, .cv-btn-reject-custom, .cv-btn-download-custom {
  flex: 1;
  padding: 10px;
  border-radius: 30px;
  font-weight: bold;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  cursor: pointer;
  transition: 0.3s;
  border: none;
}

.cv-btn-accept-custom {
  background: #2e7d32;
  color: white;
}

.cv-btn-accept-custom:hover:not(:disabled) {
  background: #1b5e20;
  transform: translateY(-2px);
}

.cv-btn-accept-custom:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.cv-btn-reject-custom {
  background: #f5f5f5;
  color: #e53e3e;
  border: 1px solid #ffcdd2;
}

.cv-btn-reject-custom:hover:not(:disabled) {
  background: #ffebee;
  transform: translateY(-2px);
}

.cv-btn-reject-custom:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.cv-btn-download-custom {
  background: #1976d2;
  color: white;
}

.cv-btn-download-custom:hover {
  background: #0d47a1;
  transform: translateY(-2px);
}

.text-muted-custom {color: #a0957f;}
.mt-4 {margin-top: 1.5rem;}
.small { font-size: 0.75rem;}

/* Responsive */
@media (max-width: 900px) {
  .cv-full-two-columns {grid-template-columns: 1fr;gap: 1rem;}
  .cv-full-body {padding: 1rem;}
  .cv-actions-custom { flex-direction: column;}
  .main-content-glitz { padding: 1rem; }
  .sidebar-glitz { width: 80px; padding: 1rem 0.5rem; }
  .sidebar-glitz .brand-section h1,
  .sidebar-glitz .badge-glitz-premium,
  .sidebar-glitz .menu-item-glitz span { display: none; }
  .sidebar-glitz .menu-item-glitz { justify-content: center; }
  .sidebar-glitz .menu-item-glitz ion-icon { margin: 0; font-size: 1.3rem; }
}
</style>