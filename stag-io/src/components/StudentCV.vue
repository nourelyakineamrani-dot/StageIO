<template>
  <div class="cv-page-container">
    <header class="cv-header-bar">
      <div class="header-left">
        <router-link :to="{ name: 'StudentDashboard' }" class="back-btn">
          <ion-icon name="chevron-back-outline"></ion-icon>
        </router-link>
        <h1 class="page-title">Professional Resume</h1>
      </div>
      <div class="header-right">
        <button @click="toggleEdit" class="btn-toggle" :class="{ 'is-editing': isEditing }">
          <ion-icon :name="isEditing ? 'eye-outline' : 'pencil-outline'"></ion-icon>
          <span>{{ isEditing ? 'Switch to View' : 'Edit Profile' }}</span>
        </button>
        <button v-if="isEditing" @click="submitCV" class="btn-save" :disabled="loading">
          <ion-icon name="checkmark-done-outline"></ion-icon>
          {{ loading ? 'Saving...' : 'Save Changes' }}
        </button>
      </div>
    </header>

    <div class="cv-main-layout">
      <!-- Left Panel -->
      <aside class="cv-left-pane">
        <div class="profile-card">
          <div class="image-container" @click="isEditing && triggerUpload()">
            <img v-if="imagePreview && !isPDF" :src="imagePreview" class="profile-img">
            <div v-else-if="isPDF" class="pdf-icon">
              <ion-icon name="document-text"></ion-icon>
              <span class="pdf-label">CV.pdf</span>
            </div>
            <div v-else class="img-placeholder">
              <ion-icon name="camera-outline"></ion-icon>
            </div>
            <div v-if="isEditing" class="upload-badge">
              <ion-icon name="cloud-upload-outline"></ion-icon>
            </div>
          </div>
          <input type="file" id="fileInput" @change="handleFile" accept=".pdf,.jpg,.jpeg,.png" hidden>
          
          <h2 class="user-name">{{ form.name || 'Student Name' }}</h2>
          <p class="user-major">{{ form.speciality || 'Major / Speciality' }}</p>
        </div>

        <div class="contact-section">
          <h3 class="section-label">Contact Info</h3>
          <div class="input-item">
            <ion-icon name="call-outline"></ion-icon>
            <input v-model="form.phone" :disabled="!isEditing" placeholder="Phone Number">
          </div>
          <div class="input-item">
            <ion-icon name="logo-github"></ion-icon>
            <input v-model="form.github_link" :disabled="!isEditing" placeholder="GitHub URL">
          </div>
          <div class="input-item">
            <ion-icon name="link-outline"></ion-icon>
            <input v-model="form.portfolio_link" :disabled="!isEditing" placeholder="Portfolio Link">
          </div>
        </div>

        <div class="skills-section">
          <h3 class="section-label">Top Skills</h3>
          <div v-if="!isEditing" class="skills-list">
            <span v-for="skillId in form.skills" :key="skillId" class="skill-tag">
              {{ getSkillName(skillId) }}
            </span>
            <span v-if="form.skills.length === 0" class="no-skills">No skills added</span>
          </div>
          <div v-else>
            <select v-model="form.skills" multiple class="skills-select" size="5">
              <option v-for="s in availableSkills" :key="s.id" :value="s.id">
                {{ s.name }}
              </option>
            </select>
            <p class="skills-hint">Hold Ctrl/Cmd to select multiple skills</p>
          </div>
        </div>
      </aside>

      <!-- Right Panel -->
      <section class="cv-right-pane">
        <div class="content-block">
          <h3 class="block-title">
            <ion-icon name="school-outline"></ion-icon> 
            Education & Background
          </h3>
          <div class="edu-card">
            <div class="row g-3">
              <div class="col-12">
                <label class="field-label">University</label>
                <input v-model="form.university" :disabled="!isEditing" class="edu-input" placeholder="e.g., University of Constantine">
              </div>
              <div class="col-md-6">
                <label class="field-label">Speciality</label>
                <input v-model="form.speciality" :disabled="!isEditing" class="edu-input" placeholder="e.g., Computer Science">
              </div>
              <div class="col-md-6">
                <label class="field-label">Level / Year</label>
                <input v-model="form.level" :disabled="!isEditing" class="edu-input" placeholder="e.g., Master 2">
              </div>
            </div>
          </div>
        </div>

        <div class="content-block mt-4">
          <h3 class="block-title">
            <ion-icon name="ribbon-outline"></ion-icon> 
            Certifications & Projects
          </h3>
          <p class="text-muted small">List your academic projects, certifications, or achievements to stand out to employers.</p>
          <textarea 
            v-model="form.projects" 
            :disabled="!isEditing" 
            class="bio-textarea mini"
            placeholder="Example:&#10;• Graduation Project: AI-based Internship Platform&#10;• Certified Python Developer - Google&#10;• Developed a full-stack e-commerce website"
            rows="6"
          ></textarea>
        </div>
      </section>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';

const router = useRouter();

// ==================== STATE ====================
const isEditing = ref(false);
const loading = ref(false);
const imagePreview = ref(null);
const isPDF = ref(false);
const availableSkills = ref([]);

const form = ref({ 
  name: '', 
  university: '', 
  speciality: '', 
  level: '', 
  phone: '', 
  github_link: '', 
  portfolio_link: '', 
  projects: '', 
  skills: [], 
  cv_file: null,
  cv_url: null
});

// ==================== API CONFIG ====================
const getToken = () => localStorage.getItem('token');
const getConfig = () => ({
  headers: { 
    'Authorization': `Bearer ${getToken()}`,
    'Accept': 'application/json'
  }
});

// ==================== HELPERS ====================
const toggleEdit = () => {
  isEditing.value = !isEditing.value;
};

const triggerUpload = () => {
  document.getElementById('fileInput').click();
};

const getSkillName = (id) => {
  const skill = availableSkills.value.find(s => s.id === id);
  return skill ? skill.name : '';
};

const handleFile = (e) => {
  const file = e.target.files[0];
  if (!file) return;
  
  form.value.cv_file = file;
  
  if (file.type.includes('image')) {
    imagePreview.value = URL.createObjectURL(file);
    isPDF.value = false;
  } else if (file.type === 'application/pdf') {
    isPDF.value = true;
    imagePreview.value = null;
  } else {
    alert('Please upload a PDF or image file (JPG, PNG)');
    e.target.value = '';
    form.value.cv_file = null;
  }
};

// ==================== FETCH DATA ====================
const fetchSkills = async () => {
  try {
    const response = await axios.get('http://127.0.0.1:8000/api/skills', getConfig());
    availableSkills.value = response.data;
  } catch (error) {
    console.error("Error loading skills:", error);
  }
};

const fetchProfile = async () => {
  try {
    const token = getToken();
    if (!token) {
      router.push('/');
      return;
    }

    const response = await axios.get('http://127.0.0.1:8000/api/profile/me', getConfig());
    const profileData = response.data;
    
    if (profileData) {
      form.value = {
        name: profileData.name || profileData.user?.name || '',
        university: profileData.university || '',
        speciality: profileData.speciality || '',
        level: profileData.level || '',
        phone: profileData.phone || '',
        github_link: profileData.github_link || '',
        portfolio_link: profileData.portfolio_link || '',
        projects: profileData.projects || '',
        skills: profileData.skills ? profileData.skills.map(s => s.id) : [],
        cv_file: null,
        cv_url: profileData.cv_url || null
      };

      // Handle CV preview
      if (profileData.cv_file) {
        isPDF.value = profileData.cv_file.endsWith('.pdf');
        if (!isPDF.value && profileData.cv_url) {
          imagePreview.value = profileData.cv_url;
        } else {
          imagePreview.value = null;
        }
      }
    }
  } catch (error) {
    console.error("Error loading profile:", error);
    if (error.response?.status === 401) {
      localStorage.clear();
      router.push('/');
    }
  }
};

// ==================== SAVE DATA ====================
const submitCV = async () => {
  loading.value = true;
  const data = new FormData();
  
  // Add all text fields
  if (form.value.university) data.append('university', form.value.university);
  if (form.value.speciality) data.append('speciality', form.value.speciality);
  if (form.value.level) data.append('level', form.value.level);
  if (form.value.phone) data.append('phone', form.value.phone);
  if (form.value.github_link) data.append('github_link', form.value.github_link);
  if (form.value.portfolio_link) data.append('portfolio_link', form.value.portfolio_link);
  if (form.value.projects) data.append('projects', form.value.projects);
  
  // Add skills
  if (form.value.skills && form.value.skills.length > 0) {
    form.value.skills.forEach(id => data.append('skills[]', id));
  }
  
  // Add file if new file selected
  if (form.value.cv_file instanceof File) {
    data.append('cv_file', form.value.cv_file);
  }

  try {
    const response = await axios.post('http://127.0.0.1:8000/api/profile/update', data, {
      headers: { 
        ...getConfig().headers, 
        'Content-Type': 'multipart/form-data'
      }
    });
    
    if (response.data.success) {
      isEditing.value = false;
      alert(' Profile saved successfully!');
      // Reload profile to get updated data
      await fetchProfile();
    } else {
      alert(' Error: ' + (response.data.message || 'Unknown error'));
    }
  } catch (error) {
    console.error("Error saving profile:", error);
    const errorMsg = error.response?.data?.message || error.message;
    alert(' Error saving changes: ' + errorMsg);
  } finally { 
    loading.value = false; 
  }
};

// ==================== LIFECYCLE ====================
onMounted(() => {
  const token = getToken();
  if (!token) {
    router.push('/');
    return;
  }
  fetchSkills();
  fetchProfile();
});
</script>

<style scoped>
.cv-page-container {
  min-height: 100vh;
  background-color: #fffcf1;
  display: flex;
  flex-direction: column;
  font-family: 'Inter', 'Segoe UI', sans-serif;
}

/* Header */
.cv-header-bar {
  background: white;
  padding: 1rem 2.5rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid #efeae2;
  box-shadow: 0 2px 8px rgba(0,0,0,0.02);
}

.header-left {
  display: flex;
  align-items: center;
  gap: 15px;
}

.back-btn { 
  background: #fdfaf0;
  color: #7a523d;
  width: 40px;
  height: 40px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  text-decoration: none;
  font-size: 1.2rem;
  transition: all 0.3s ease;
}

.back-btn:hover {
  background: #e8e0d5;
  transform: translateX(-3px);
}

.page-title {
  font-size: 1.25rem;
  font-weight: 700;
  color: #625a41;
  margin: 0;
}

.header-right {
  display: flex;
  gap: 10px;
}

.btn-toggle, .btn-save {
  padding: 8px 18px;
  border-radius: 12px;
  border: none;
  font-weight: 600;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.btn-toggle {
  background: #fdfaf0;
  color: #7a523d;
}

.btn-toggle.is-editing {
  background: #625a41;
  color: white;
}

.btn-toggle:hover {
  transform: translateY(-2px);
}

.btn-save {
  background: #c5a059;
  color: white;
}

.btn-save:hover:not(:disabled) {
  background: #a88848;
  transform: translateY(-2px);
}

.btn-save:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

/* Main Layout */
.cv-main-layout {
  display: flex;
  flex: 1;
  padding: 2rem;
  gap: 2rem;
  max-width: 1400px;
  margin: 0 auto;
  width: 100%;
}

/* Left Panel */
.cv-left-pane {
  width: 340px;
  background: white;
  border-radius: 24px;
  padding: 2rem;
  box-shadow: 0 4px 20px rgba(0,0,0,0.04);
  height: fit-content;
  position: sticky;
  top: 20px;
}

.profile-card {
  text-align: center;
  margin-bottom: 2rem;
}

.image-container {
  width: 140px;
  height: 140px;
  background: #fdfaf5;
  border: 2px dashed #e3d1b6;
  border-radius: 50%;
  margin: 0 auto 1rem;
  position: relative;
  cursor: pointer;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.3s ease;
}

.image-container:hover {
  border-color: #c5a059;
}

.profile-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.pdf-icon {
  text-align: center;
  color: #c5a059;
}

.pdf-icon ion-icon {
  font-size: 48px;
}

.pdf-label {
  display: block;
  font-size: 11px;
  color: #a0957f;
}

.img-placeholder ion-icon {
  font-size: 48px;
  color: #e3d1b6;
}

.upload-badge {
  position: absolute;
  bottom: 0;
  right: 0;
  background: #c5a059;
  color: white;
  width: 36px;
  height: 36px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1rem;
}

.user-name {
  font-size: 1.4rem;
  color: #625a41;
  font-weight: 800;
  margin-bottom: 5px;
}

.user-major {
  font-size: 0.85rem;
  color: #c5a059;
  font-weight: 600;
  text-transform: uppercase;
}

/* Sections */
.section-label {
  font-size: 0.7rem;
  color: #c5a059;
  text-transform: uppercase;
  letter-spacing: 1px;
  margin-bottom: 1rem;
  border-bottom: 1px solid #f0e6d6;
  padding-bottom: 8px;
}

.contact-section, .skills-section {
  margin-bottom: 2rem;
}

.input-item {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 12px;
  color: #625a41;
  padding: 8px 0;
  border-bottom: 1px solid #f5f0e6;
}

.input-item ion-icon {
  font-size: 1.2rem;
  color: #c5a059;
}

.input-item input {
  border: none;
  background: transparent;
  font-size: 0.9rem;
  width: 100%;
  padding: 5px 0;
}

.input-item input:focus {
  outline: none;
}

.input-item input:disabled {
  color: #625a41;
}

/* Skills */
.skills-list {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.skill-tag {
  background: #fdfaf5;
  color: #7a523d;
  padding: 5px 14px;
  border-radius: 20px;
  font-size: 0.8rem;
  font-weight: 500;
  border: 1px solid #e3d1b6;
}

.no-skills {
  color: #a0957f;
  font-size: 0.85rem;
}

.skills-select {
  width: 100%;
  border: 1px solid #e3d1b6;
  border-radius: 12px;
  padding: 10px;
  color: #625a41;
  background: #fffcf1;
  font-size: 0.85rem;
}

.skills-hint {
  font-size: 0.7rem;
  color: #a0957f;
  margin-top: 8px;
}

/* Right Panel */
.cv-right-pane {
  flex: 1;
}

.content-block {
  background: white;
  border-radius: 24px;
  padding: 1.8rem;
  box-shadow: 0 4px 20px rgba(0,0,0,0.04);
}

.block-title {
  font-size: 1.1rem;
  color: #625a41;
  font-weight: 700;
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 1.5rem;
}

.block-title ion-icon {
  font-size: 1.3rem;
  color: #c5a059;
}

.edu-input {
  width: 100%;
  padding: 10px 0;
  border: none;
  border-bottom: 1px solid #f0eee9;
  font-size: 0.95rem;
  color: #333;
  background: transparent;
  transition: all 0.3s ease;
}

.edu-input:focus {
  outline: none;
  border-bottom-color: #c5a059;
}

.edu-input:disabled {
  color: #555;
}

.field-label {
  font-size: 0.7rem;
  color: #a0957f;
  margin-bottom: 5px;
  display: block;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.bio-textarea {
  width: 100%;
  border: 1px solid #f0e6d6;
  background: #fffcf1;
  border-radius: 16px;
  padding: 15px;
  font-size: 0.9rem;
  color: #444;
  resize: vertical;
  font-family: inherit;
}

.bio-textarea:focus {
  outline: none;
  border-color: #c5a059;
}

.bio-textarea:disabled {
  background: transparent;
  border-color: #f0e6d6;
}

.bio-textarea.mini {
  min-height: 150px;
}

.text-muted {
  color: #a0957f;
}

.small {
  font-size: 0.75rem;
}

.mt-4 {
  margin-top: 1.5rem;
}

/* CV Download Link */
.cv-download-link {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: #fdfaf5;
  color: #c5a059;
  padding: 10px 20px;
  border-radius: 50px;
  text-decoration: none;
  font-weight: 600;
  transition: all 0.3s ease;
  border: 1px solid #e3d1b6;
}

.cv-download-link:hover {
  background: #c5a059;
  color: white;
  transform: translateY(-2px);
}

/* Responsive */
@media (max-width: 992px) {
  .cv-main-layout {
    flex-direction: column;
  }
  
  .cv-left-pane {
    width: 100%;
    position: static;
  }
  
  .cv-header-bar {
    padding: 1rem;
    flex-wrap: wrap;
    gap: 10px;
  }
  
  .header-right {
    margin-left: auto;
  }
}

@media (max-width: 768px) {
  .cv-main-layout {
    padding: 1rem;
  }
  
  .content-block {
    padding: 1.2rem;
  }
  
  .btn-toggle span, .btn-save span {
    display: none;
  }
  
  .btn-toggle, .btn-save {
    padding: 8px 12px;
  }
  
  .page-title {
    font-size: 1rem;
  }
}
</style>