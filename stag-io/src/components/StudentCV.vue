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
        <button @click="downloadCVAsPDF" class="btn-download" :disabled="loading">
          <ion-icon name="download-outline"></ion-icon>
          <span>{{ loading ? 'Generating...' : 'Download PDF' }}</span>
        </button>
        <button @click="toggleEdit" class="btn-toggle" :class="{ 'is-editing': isEditing }">
          <ion-icon :name="isEditing ? 'eye-outline' : (hasProfile ? 'pencil-outline' : 'add-outline')"></ion-icon>
          <span>{{ isEditing ? 'Switch to View' : (hasProfile ? 'Edit Profile' : 'Add Profile') }}</span>
        </button>
        <button v-if="isEditing" @click="submitCV" class="btn-save" :disabled="loading">
          <ion-icon name="checkmark-done-outline"></ion-icon>
          {{ loading ? 'Saving...' : 'Save Changes' }}
        </button>
      </div>
    </header>

    <div class="cv-main-layout" id="cv-content">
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
          <div class="edu-field">
            <label class="field-label">University</label>
            <input v-model="form.university" :disabled="!isEditing" class="edu-input" placeholder="University">
          </div>
          <div class="edu-field">
            <label class="field-label">Speciality</label>
            <input v-model="form.speciality" :disabled="!isEditing" class="edu-input" placeholder="Speciality">
          </div>
          <div class="edu-field">
            <label class="field-label">Level / Year</label>
            <input v-model="form.level" :disabled="!isEditing" class="edu-input" placeholder="Level / Year">
          </div>
        </div>

        <div class="content-block mt-4">
          <h3 class="block-title">
            <ion-icon name="ribbon-outline"></ion-icon> 
            Certifications & Projects
          </h3>
          <p class="text-muted small">List your academic projects, certifications, or achievements</p>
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
import html2pdf from 'html2pdf.js';

const router = useRouter();

const isEditing = ref(false);
const loading = ref(false);
const imagePreview = ref(null);
const isPDF = ref(false);
const availableSkills = ref([]);
const currentImageData = ref(null);
const hasProfile = ref(false);

const form = ref({ 
  name: '', university: '', speciality: '', level: '', phone: '', 
  github_link: '', portfolio_link: '', projects: '', skills: [], 
  cv_file: null, cv_url: null
});

const getToken = () => localStorage.getItem('token');
const getConfig = () => ({
  headers: { 'Authorization': `Bearer ${getToken()}`, 'Accept': 'application/json' }
});

const toggleEdit = () => { 
  if (!hasProfile.value && !isEditing.value) {
    isEditing.value = true;
  } else {
    isEditing.value = !isEditing.value;
  }
};
const triggerUpload = () => { document.getElementById('fileInput').click(); };
const getSkillName = (id) => { const skill = availableSkills.value.find(s => s.id === id); return skill ? skill.name : ''; };

const handleFile = (e) => {
  const file = e.target.files[0];
  if (!file) return;
  form.value.cv_file = file;
  if (file.type.includes('image')) {
    const reader = new FileReader();
    reader.onload = (event) => {
      currentImageData.value = event.target.result;
      imagePreview.value = event.target.result;
    };
    reader.readAsDataURL(file);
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

const downloadCVAsPDF = async () => {
  if (loading.value) return;
  loading.value = true;
  
  try {
    const element = document.getElementById('cv-content');
    const clone = element.cloneNode(true);
    
    // ✅ فقط قم بإزالة أزرار الرفع (upload badges) ولا تلمس الصورة
    clone.querySelectorAll('.upload-badge').forEach(btn => btn.remove());
    
    // ✅ تأكد من أن الصورة مرئية في الـ PDF
    const img = clone.querySelector('.profile-img');
    if (img && imagePreview.value) {
      img.src = imagePreview.value;
      img.style.display = 'block';
      img.style.width = '100%';
      img.style.height = '100%';
      img.style.objectFit = 'cover';
      img.style.borderRadius = '50%';
    }
    
    // تأكد من أن حاوية الصورة مرئية
    const imgContainer = clone.querySelector('.image-container');
    if (imgContainer) {
      imgContainer.style.display = 'flex';
      imgContainer.style.justifyContent = 'center';
      imgContainer.style.alignItems = 'center';
    }
    
    // Convert inputs to text for PDF
    const inputs = clone.querySelectorAll('input, textarea');
    inputs.forEach(input => {
      const parent = input.parentNode;
      const value = input.value || '';
      const displayDiv = document.createElement('div');
      displayDiv.className = 'field-value';
      displayDiv.textContent = value;
      displayDiv.style.padding = '8px 0';
      displayDiv.style.fontSize = '0.9rem';
      displayDiv.style.color = '#333';
      displayDiv.style.borderBottom = '1px solid #f0eee9';
      parent.replaceChild(displayDiv, input);
    });
    
    const tempContainer = document.createElement('div');
    tempContainer.appendChild(clone);
    tempContainer.style.backgroundColor = '#fffcf1';
    tempContainer.style.padding = '20px';
    tempContainer.style.width = '800px';
    tempContainer.style.margin = '0 auto';
    document.body.appendChild(tempContainer);
    
    await html2pdf().set({
      margin: [0.3, 0.3, 0.3, 0.3],
      filename: `${form.value.name || 'CV'}_${new Date().toISOString().slice(0,10)}.pdf`,
      image: { type: 'jpeg', quality: 0.98 },
      html2canvas: { scale: 2, useCORS: true, logging: false },
      jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
    }).from(tempContainer).save();
    
    document.body.removeChild(tempContainer);
  } catch (error) {
    console.error('Error generating PDF:', error);
    alert('Error generating PDF: ' + error.message);
  } finally {
    loading.value = false;
  }
};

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
    if (!token) { router.push('/'); return; }

    const response = await axios.get('http://127.0.0.1:8000/api/profile/me', getConfig());
    const profileData = response.data;
    
    const hasExistingData = profileData && (
      profileData.university || 
      profileData.speciality || 
      profileData.level || 
      profileData.phone || 
      profileData.github_link || 
      profileData.portfolio_link || 
      profileData.projects || 
      (profileData.skills && profileData.skills.length > 0) ||
      profileData.cv_url
    );
    
    hasProfile.value = hasExistingData;
    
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

      if (profileData.cv_file && profileData.cv_url && !profileData.cv_file.endsWith('.pdf')) {
        imagePreview.value = profileData.cv_url;
        try {
          const imgResponse = await fetch(profileData.cv_url);
          const blob = await imgResponse.blob();
          const reader = new FileReader();
          reader.onloadend = () => { currentImageData.value = reader.result; };
          reader.readAsDataURL(blob);
        } catch(e) { console.error('Error loading image:', e); }
      }
    }
  } catch (error) {
    if (error.response?.status === 401) { localStorage.clear(); router.push('/'); }
  }
};

const submitCV = async () => {
  loading.value = true;
  const data = new FormData();
  
  if (form.value.university) data.append('university', form.value.university);
  if (form.value.speciality) data.append('speciality', form.value.speciality);
  if (form.value.level) data.append('level', form.value.level);
  if (form.value.phone) data.append('phone', form.value.phone);
  if (form.value.github_link) data.append('github_link', form.value.github_link);
  if (form.value.portfolio_link) data.append('portfolio_link', form.value.portfolio_link);
  if (form.value.projects) data.append('projects', form.value.projects);
  if (form.value.skills?.length) form.value.skills.forEach(id => data.append('skills[]', id));
  if (form.value.cv_file instanceof File) data.append('cv_file', form.value.cv_file);

  try {
    const response = await axios.post('http://127.0.0.1:8000/api/profile/update', data, {
      headers: { ...getConfig().headers, 'Content-Type': 'multipart/form-data' }
    });
    if (response.data.success) {
      isEditing.value = false;
      hasProfile.value = true;
      alert('Profile saved successfully!');
      await fetchProfile();
    }
  } catch (error) {
    alert('Error saving changes: ' + (error.response?.data?.message || error.message));
  } finally { loading.value = false; }
};

onMounted(() => {
  const token = getToken();
  if (!token) { router.push('/'); return; }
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

.cv-header-bar {
  background: white;
  padding: 1rem 2.5rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid #efeae2;
}

.header-left { display: flex; align-items: center; gap: 15px; }
.back-btn { 
  background: #fdfaf0; color: #7a523d; width: 40px; height: 40px;
  border-radius: 12px; display: flex; align-items: center; justify-content: center;
  text-decoration: none; font-size: 1.2rem; transition: all 0.3s ease;
}
.back-btn:hover { background: #e8e0d5; transform: translateX(-3px); }
.page-title { font-size: 1.25rem; font-weight: 700; color: #625a41; margin: 0; }
.header-right { display: flex; gap: 10px; }

.btn-download {
  background: #e3d1b6; color: white; padding: 8px 18px; border-radius: 12px;
  border: none; font-weight: 600; display: inline-flex; align-items: center;
  gap: 8px; cursor: pointer; transition: all 0.3s ease;
}
.btn-download:hover:not(:disabled) { background: #e3d9b8; transform: translateY(-2px); }
.btn-download:disabled { opacity: 0.6; cursor: not-allowed; }

.btn-toggle, .btn-save {
  padding: 8px 18px; border-radius: 12px; border: none; font-weight: 600;
  display: inline-flex; align-items: center; gap: 8px; cursor: pointer;
  transition: all 0.3s ease;
}
.btn-toggle { background: #fdfaf0; color: #7a523d; }
.btn-toggle.is-editing { background: #625a41; color: white; }
.btn-toggle:hover { transform: translateY(-2px); }
.btn-save { background: #c5a059; color: white; }
.btn-save:hover:not(:disabled) { background: #a88848; transform: translateY(-2px); }
.btn-save:disabled { opacity: 0.6; cursor: not-allowed; }

.cv-main-layout {
  display: flex; flex: 1; padding: 2rem; gap: 2rem;
  max-width: 1200px; margin: 0 auto; width: 100%;
}

.cv-left-pane {
  width: 320px; background: white; border-radius: 24px;
  padding: 1.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.04);
}

.profile-card { text-align: center; margin-bottom: 1.5rem; }
.image-container {
  width: 120px; height: 120px; background: #fdfaf5;
  border: 2px dashed #e3d1b6; border-radius: 50%; margin: 0 auto 1rem;
  position: relative; cursor: pointer; overflow: hidden;
  display: flex; align-items: center; justify-content: center;
  transition: all 0.3s ease;
}
.image-container:hover { border-color: #c5a059; }
.profile-img { width: 100%; height: 100%; object-fit: cover; }
.pdf-icon { text-align: center; color: #c5a059; }
.pdf-icon ion-icon { font-size: 48px; }
.pdf-label { display: block; font-size: 11px; color: #a0957f; }
.img-placeholder ion-icon { font-size: 48px; color: #e3d1b6; }
.upload-badge {
  position: absolute; bottom: 0; right: 0; background: #c5a059;
  color: white; width: 32px; height: 32px; border-radius: 50%;
  display: flex; align-items: center; justify-content: center; font-size: 0.9rem;
}
.user-name { font-size: 1.3rem; color: #625a41; font-weight: 800; margin-bottom: 5px; }
.user-major { font-size: 0.8rem; color: #c5a059; font-weight: 600; text-transform: uppercase; }

.section-label {
  font-size: 0.7rem; color: #c5a059; text-transform: uppercase;
  letter-spacing: 1px; margin-bottom: 0.8rem;
  border-bottom: 1px solid #f0e6d6; padding-bottom: 6px;
}
.contact-section, .skills-section { margin-bottom: 1.5rem; }

.input-item {
  display: flex; align-items: center; gap: 10px; margin-bottom: 10px;
  color: #625a41; padding: 5px 0; border-bottom: 1px solid #f5f0e6;
}
.input-item ion-icon { font-size: 1.1rem; color: #c5a059; }
.input-item input {
  border: none; background: transparent; font-size: 0.85rem;
  width: 100%; padding: 4px 0;
}
.input-item input:focus { outline: none; }
.input-item input:disabled { color: #625a41; }

.skills-list { display: flex; flex-wrap: wrap; gap: 6px; }
.skill-tag {
  background: #fdfaf5; color: #7a523d; padding: 4px 12px;
  border-radius: 20px; font-size: 0.75rem; font-weight: 500;
  border: 1px solid #e3d1b6;
}
.no-skills { color: #a0957f; font-size: 0.8rem; }
.skills-select {
  width: 100%; border: 1px solid #e3d1b6; border-radius: 12px;
  padding: 8px; color: #625a41; background: #fffcf1; font-size: 0.8rem;
}
.skills-hint { font-size: 0.65rem; color: #a0957f; margin-top: 6px; }

.cv-right-pane { flex: 1; }
.content-block {
  background: white; border-radius: 24px; padding: 1.5rem;
  box-shadow: 0 4px 20px rgba(0,0,0,0.04); margin-bottom: 1.2rem;
}
.block-title {
  font-size: 1rem; color: #625a41; font-weight: 700;
  display: flex; align-items: center; gap: 8px; margin-bottom: 1rem;
  border-bottom: 1px solid #f0e6d6; padding-bottom: 8px;
}
.block-title ion-icon { font-size: 1.2rem; color: #c5a059; }
.edu-field { margin-bottom: 1rem; }
.field-label {
  font-size: 0.7rem; color: #c5a059; text-transform: uppercase;
  letter-spacing: 0.5px; margin-bottom: 4px; display: block; font-weight: 600;
}
.edu-input {
  width: 100%; padding: 8px 0; border: none; border-bottom: 1px solid #f0eee9;
  font-size: 0.9rem; color: #333; background: transparent;
}
.edu-input:focus { outline: none; border-bottom-color: #c5a059; }
.edu-input:disabled { color: #555; }

.bio-textarea {
  width: 100%; border: 1px solid #f0e6d6; background: #fffcf1;
  border-radius: 16px; padding: 12px; font-size: 0.85rem;
  color: #444; resize: vertical; font-family: inherit;
}
.bio-textarea:focus { outline: none; border-color: #c5a059; }
.bio-textarea:disabled { background: transparent; border-color: #f0e6d6; }
.bio-textarea.mini { min-height: 120px; }

.text-muted { color: #a0957f; }
.small { font-size: 0.7rem; margin-bottom: 0.8rem; }
.mt-4 { margin-top: 0; }

@media (max-width: 992px) {
  .cv-main-layout { flex-direction: column; padding: 1rem; }
  .cv-left-pane { width: 100%; }
}
@media (max-width: 768px) {
  .btn-toggle span, .btn-save span, .btn-download span { display: none; }
  .btn-toggle, .btn-save, .btn-download { padding: 8px 12px; }
  .page-title { font-size: 1rem; }
}
</style>