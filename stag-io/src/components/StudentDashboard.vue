<script setup>
import { ref, onMounted, watch } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';

const router = useRouter();
const loading = ref(true);
const internships = ref([]);
const skillsList = ref([]);
const selectedInternship = ref(null);

// Filter Refs
const searchQuery = ref('');
const selectedWilaya = ref('');
const selectedType = ref('');
const selectedSkill = ref('');

const wilayas = ['Adrar','Alger','Annaba','Aïn Defla','Aïn Témouchent','Batna','Béchar','Béjaïa','Biskra','Blida','Bouira','Boumerdès','Chlef','Constantine','Djelfa','El Bayadh','El Tarf','Ghardaïa','Guelma','Illizi','Jijel','Khenchela','Laghouat','Mila','Mostaganem',"M'Sila",'Naâma','Oran','Ouargla','Oum El Bouaghi','Relizane','Saïda','Sétif','Sidi Bel Abbès','Skikda','Souk Ahras','Tamanrasset','Tébessa','Tiaret','Tindouf','Tipaza','Tissemsilt','Tizi Ouzou','Tlemcen'];
const config = { 
  headers: { Authorization: `Bearer ${localStorage.getItem('token')}` } 
};

const fetchOffers = async () => {
  loading.value = true;
  try {
    const res = await axios.get('http://127.0.0.1:8000/api/all-offers', {
      headers: config.headers,
      params: {
        title: searchQuery.value,
        wilaya: selectedWilaya.value,
        internship_type: selectedType.value,
        skill_id: selectedSkill.value
      }
    });
    internships.value = res.data;
    
    if (internships.value.length > 0) {
      selectedInternship.value = internships.value[0];
    } else {
      selectedInternship.value = null;
    }
  } catch (err) {
    console.error("Fetch error:", err);
  } finally {
    loading.value = false;
  }
};

const fetchSkills = async () => {
  try {
    const res = await axios.get('http://127.0.0.1:8000/api/skills', config);
    skillsList.value = res.data;
  } catch (err) {
    console.error("Skills fetch error", err);
  }
};

const applyNow = async (offerId) => {
  try {
    await axios.post('http://127.0.0.1:8000/api/applications/apply', 
      { offer_id: offerId }, 
      config
    );
    alert("Success: Application sent!");
  } catch (err) {
    alert("Error: " + (err.response?.data?.message || "Failed to apply"));
  }
};

watch([searchQuery, selectedWilaya, selectedType, selectedSkill], () => {
  fetchOffers();
});

onMounted(() => {
  fetchOffers();
  fetchSkills();
});

const logout = () => {
  localStorage.clear();
  router.push('/');
};
</script>

<template>
  <div class="dashboard-wrapper">
    <aside class="sidebar">
      <div class="logo-section">
        <h1 class="logo">Stage<span class="logo-gold">IO</span></h1>
        <div class="badge-portal">STUDENT PORTAL</div>
      </div>
      <div class="menus">
        <router-link :to="{ name: 'StudentDashboard' }" class="menu-link" active-class="active">
          <ion-icon name="grid-outline"></ion-icon> Dashboard
        </router-link>
        
        <router-link to="/create-cv" class="menu-link" active-class="active">
          <ion-icon name="id-card-outline"></ion-icon> Create CV
        </router-link>

        <router-link to="/applications" class="menu-link" active-class="active">
          <ion-icon name="newspaper-outline"></ion-icon> My Applications
        </router-link>

        <a href="#" @click.prevent="logout" class="menu-link logout-link mt-auto">
          <ion-icon name="log-out-outline"></ion-icon> Logout
        </a>
      </div>
    </aside>

    <main class="main">
      <div class="search">
        <input 
          type="text" 
          v-model="searchQuery" 
          placeholder="Search by title..."
        >
        <button class="btn-search" @click="fetchOffers">
          <ion-icon name="search-outline"></ion-icon>
        </button>
      </div>

      <div class="filter-section mt-4">
        <p class="fw-bold text-brown mb-2">Find your perfect match</p>
        <div class="row g-2">
          <div class="col-md-4">
            <select v-model="selectedWilaya" class="form-select filter-select">
              <option value="">All Wilayas</option>
              <option v-for="city in wilayas" :key="city" :value="city">{{ city }}</option>
            </select>
          </div>
         
          <div class="col-md-4">
            <select v-model="selectedSkill" class="form-select filter-select">
              <option value="">All Skills</option>
              <option v-for="skill in skillsList" :key="skill.id" :value="skill.id">
                {{ skill.name }}
              </option>
            </select>
          </div>
        </div>
      </div>

      <div class="internship-grid mt-4">
        <div v-if="loading" class="text-center w-100 py-5 text-brown">
          <div class="spinner-border spinner-border-sm me-2"></div> Loading...
        </div>

        <div 
          v-for="intern in internships" 
          :key="intern.id"
          :class="['grid-card', { active: selectedInternship?.id === intern.id }]"
          @click="selectedInternship = intern"
        >
          <div class="card-icon">
            <ion-icon name="briefcase-outline"></ion-icon>
          </div>
          <h3 class="card-title text-truncate w-100 px-2">{{ intern.title }}</h3>
          <div class="card-footer">
            <span class="post-count text-uppercase small">{{ intern.wilaya || 'Algeria' }}</span>
          </div>
        </div>

        <div v-if="!loading && internships.length === 0" class="text-center w-100 py-5 text-muted">
          No internships match your filters.
        </div>
      </div>
    </main>

    <aside class="detail-sidebar" v-if="selectedInternship">
      <div class="detail-header text-center">
        <div class="detail-img-placeholder">
           <ion-icon name="business-outline"></ion-icon>
        </div>
        <h2 class="mt-3 h5 fw-bold">{{ selectedInternship.title }}</h2>
        <p class="text-brown fw-bold mb-1">{{ selectedInternship.company?.company_name || 'Partner Company' }}</p>
        <span class="badge-gold">{{ selectedInternship.internship_type }}</span>
      </div>
      
      <div class="detail-desc mt-3">
        <h4 class="h6 fw-bold border-bottom pb-2">Required Skills</h4>
        <div class="d-flex flex-wrap gap-1 mb-3">
          <span v-for="s in selectedInternship.skills" :key="s.id" class="skill-tag">
            {{ s.name }}
          </span>
          <span v-if="!selectedInternship.skills?.length" class="small text-muted">No specific skills listed</span>
        </div>

        <h4 class="h6 fw-bold border-bottom pb-2">Description</h4>
        <p class="small text-secondary">{{ selectedInternship.description }}</p>
      </div>

      <div class="mt-auto d-flex flex-column gap-2">
        <button class="btn-apply" @click="applyNow(selectedInternship.id)">Apply Now</button>
      </div>
    </aside>
  </div>
</template>

<style scoped>
/* ==================== MAIN LAYOUT ==================== */
.dashboard-wrapper { 
  display: flex; 
  width: 100vw; 
  height: 100vh; 
  background: #fdfaf5;
  overflow: hidden; 
  font-family: 'Inter', 'Segoe UI', sans-serif; 
}

/* ==================== SIDEBAR ==================== */
.sidebar { 
  width: 280px; 
  height: 100%; 
  background: white; 
  padding: 2rem 1.5rem; 
  display: flex; 
  flex-direction: column; 
  position: fixed; 
  left: 0; 
  border-right: 1px solid #f3eee1; 
  z-index: 10; 
}

.logo-section {
  text-align: center;
  margin-bottom: 2rem;
}

.logo { 
  color: #5a513d; 
  font-weight: 800; 
  font-size: 1.6rem; 
  margin-bottom: 5px;
}

.logo-gold {
  color: #c5a059;
}

.badge-portal {
  background: #5a513d;
  color: white;
  padding: 4px 12px;
  border-radius: 50px;
  font-size: 0.6rem;
  display: inline-block;
}

.menus { 
  display: flex; 
  flex-direction: column; 
  gap: 0.5rem; 
  height: 100%; 
}

.menu-link { 
  display: flex; 
  align-items: center; 
  gap: 12px;
  color: #a0957f; 
  text-decoration: none; 
  padding: 12px 16px;
  border-radius: 12px;
  transition: 0.3s ease; 
  font-size: 0.95rem; 
  font-weight: 600;
}

.menu-link ion-icon { 
  font-size: 1.2rem; 
}

.menu-link:hover, 
.menu-link.active { 
  background: #fdfaf5;
  color: #5a513d; 
}

.logout-link { 
  color: #e53e3e !important; 
  margin-top: auto;
  background: transparent;
}

.logout-link:hover {
  background: #fff5f5;
  color: #e53e3e !important;
}

/* ==================== MAIN CONTENT ==================== */
.main { 
  width: calc(100% - 560px);
  margin-left: 280px; 
  padding: 2rem; 
  overflow-y: auto; 
}

/* ==================== SEARCH BAR ==================== */
.search { 
  width: 100%; 
  display: flex; 
  background: white; 
  border-radius: 50px; 
  padding: 0.6rem 1.2rem; 
  box-shadow: 0 2px 8px rgba(0,0,0,0.04); 
  position: relative; 
  border: 1px solid #f3eee1;
}

.search input { 
  border: none; 
  outline: none; 
  width: 90%; 
  font-size: 0.9rem; 
  background: transparent;
}

.btn-search { 
  position: absolute; 
  right: 0; 
  top: 0; 
  height: 100%; 
  width: 60px; 
  background: #5a513d; 
  border: none; 
  border-radius: 0 50px 50px 0; 
  color: #fff; 
  display: flex; 
  align-items: center; 
  justify-content: center; 
  transition: 0.3s; 
  cursor: pointer;
}

.btn-search:hover { 
  background: #c5a059; 
}

/* ==================== FILTERS ==================== */
.filter-select { 
  border-radius: 12px; 
  border: 1px solid #f3eee1; 
  color: #5a513d; 
  font-size: 0.85rem; 
  padding: 0.6rem; 
  background: white;
}

.filter-select:focus { 
  border-color: #c5a059; 
  box-shadow: none; 
  outline: none;
}

/* ==================== INTERNSHIP GRID ==================== */
.internship-grid { 
  display: grid; 
  grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); 
  gap: 20px; 
}

.grid-card { 
  background: white; 
  border-radius: 18px; 
  padding: 20px; 
  text-align: center; 
  cursor: pointer; 
  transition: 0.3s; 
  box-shadow: 0 2px 8px rgba(0,0,0,0.04); 
  border: 1px solid #f3eee1; 
}

.grid-card:hover { 
  transform: translateY(-5px); 
  box-shadow: 0 6px 20px rgba(0,0,0,0.06); 
  border-color: #c5a059;
}

.grid-card.active { 
  border: 2px solid #c5a059; 
  background: #fefdf9; 
}

.card-icon { 
  font-size: 2rem; 
  color: #c5a059; 
  margin-bottom: 10px; 
}

.card-title { 
  font-size: 0.9rem; 
  font-weight: 700; 
  color: #5a513d; 
}

.post-count { 
  font-size: 0.7rem; 
  color: #a0957f; 
  font-weight: 600; 
}

/* ==================== DETAIL SIDEBAR ==================== */
.detail-sidebar { 
  width: 280px; 
  height: 100%; 
  position: fixed; 
  right: 0; 
  top: 0; 
  background: white; 
  border-left: 1px solid #f3eee1; 
  padding: 1.5rem; 
  display: flex; 
  flex-direction: column; 
  gap: 1rem; 
  overflow-y: auto;
}

.detail-img-placeholder { 
  width: 100%; 
  height: 100px; 
  background: #fdfaf5; 
  border-radius: 16px; 
  display: flex; 
  align-items: center; 
  justify-content: center; 
  font-size: 2rem; 
  color: #c5a059; 
  border: 1px solid #f3eee1;
}

.badge-gold {
  background: #fdfaf5;
  color: #c5a059;
  padding: 4px 12px;
  border-radius: 50px;
  font-size: 0.7rem;
  font-weight: 600;
  display: inline-block;
}

.skill-tag { 
  background: #fdfaf5; 
  color: #5a513d; 
  padding: 4px 10px; 
  border-radius: 20px; 
  font-size: 0.7rem; 
  border: 1px solid #f3eee1; 
}

.btn-apply { 
  background: #5a513d; 
  color: white; 
  border: none; 
  padding: 0.8rem; 
  border-radius: 12px; 
  font-weight: 600; 
  cursor: pointer; 
  transition: 0.3s; 
}

.btn-apply:hover { 
  background: #c5a059; 
  transform: translateY(-2px);
}

/* ==================== UTILITIES ==================== */
.text-brown { 
  color: #5a513d; 
}

.border-bottom {
  border-bottom: 1px solid #f3eee1 !important;
}

/* ==================== RESPONSIVE ==================== */
@media (max-width: 992px) {
  .sidebar {
    width: 80px;
    padding: 1.5rem 0.5rem;
  }
  
  .sidebar .logo-section h1,
  .sidebar .badge-portal,
  .sidebar .menu-link span {
    display: none;
  }
  
  .sidebar .menu-link {
    justify-content: center;
    padding: 12px;
  }
  
  .sidebar .menu-link ion-icon {
    margin: 0;
    font-size: 1.3rem;
  }
  
  .main {
    margin-left: 80px;
    width: calc(100% - 360px);
  }
  
  .detail-sidebar {
    width: 280px;
  }
}

@media (max-width: 768px) {
  .main {
    width: 100%;
    margin-left: 80px;
  }
  
  .detail-sidebar {
    display: none;
  }
}
</style>