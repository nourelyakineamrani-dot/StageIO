<template>
  <div class="dashboard-wrapper">
    <!-- ==================== SIDEBAR ==================== -->
    <aside class="sidebar">
      <div class="logo-section">
        <h1 class="logo">Stage<span class="logo-gold">IO</span></h1>
        <div class="badge-admin">ADMIN PORTAL</div>
      </div>
      
      <div class="menu">
        <button @click="currentSection = 'stats'" :class="['menu-btn', { active: currentSection === 'stats' }]">
          <ion-icon name="stats-chart-outline"></ion-icon>
          <span>Statistics</span>
        </button>
        
        <button @click="currentSection = 'validations'" :class="['menu-btn', { active: currentSection === 'validations' }]">
          <ion-icon name="checkmark-done-circle-outline"></ion-icon>
          <span>Pending Validations</span>
          <span v-if="pendingPlacements.length > 0" class="badge">{{ pendingPlacements.length }}</span>
        </button>
        
        <button @click="currentSection = 'validated'" :class="['menu-btn', { active: currentSection === 'validated' }]">
          <ion-icon name="document-text-outline"></ion-icon>
          <span>Validated Internships</span>
        </button>

        <button @click="currentSection = 'rejected'" :class="['menu-btn', { active: currentSection === 'rejected' }]">
          <ion-icon name="close-circle-outline"></ion-icon>
          <span>Rejected Applications</span>
        </button>
        
        <button @click="logout" class="menu-btn logout">
          <ion-icon name="log-out-outline"></ion-icon>
          <span>Logout</span>
        </button>
      </div>
    </aside>

    <!-- ==================== MAIN CONTENT ==================== -->
    <main class="main-content">
      
      <!-- ==================== STATISTICS SECTION ==================== -->
      <div v-if="currentSection === 'stats'" class="stats-section animate-fade">
        <h2 class="section-title">Placement Statistics</h2>
        <p class="section-subtitle">Overview of internship placements and validations</p>
        
        <div class="stats-grid">
          <div class="stat-card stat-card-green">
            <div class="stat-icon"><ion-icon name="people-outline"></ion-icon></div>
            <div class="stat-info">
              <h3 class="stat-value">{{ stats.placed_count || 0 }}</h3>
              <p class="stat-label">Students Placed</p>
              <small>Accepted by companies</small>
            </div>
          </div>
          
          <div class="stat-card stat-card-orange">
            <div class="stat-icon"><ion-icon name="hourglass-outline"></ion-icon></div>
            <div class="stat-info">
              <h3 class="stat-value">{{ stats.unplaced_count || 0 }}</h3>
              <p class="stat-label">Waiting Placement</p>
              <small>Not yet accepted</small>
            </div>
          </div>
          
          <div class="stat-card stat-card-gold">
            <div class="stat-icon"><ion-icon name="checkmark-done-circle-outline"></ion-icon></div>
            <div class="stat-info">
              <h3 class="stat-value">{{ stats.validated_count || 0 }}</h3>
              <p class="stat-label">Validated by Admin</p>
              <small>Documents generated</small>
            </div>
          </div>
          
          <div class="stat-card stat-card-brown">
            <div class="stat-icon"><ion-icon name="business-outline"></ion-icon></div>
            <div class="stat-info">
              <h3 class="stat-value">{{ stats.active_companies || 0 }}</h3>
              <p class="stat-label">Active Companies</p>
              <small>{{ stats.active_offers || 0 }} active offers</small>
            </div>
          </div>
        </div>

        <div class="progress-container">
          <h4 class="progress-title">Placement Progress</h4>
          <div class="progress-bar-wrapper">
            <div class="progress-label">
              <span>Placed Students</span>
              <span>{{ stats.placed_count }} / {{ stats.total_students || 0 }}</span>
            </div>
            <div class="progress-bar-bg">
              <div class="progress-bar-fill" :style="{ width: placementPercentage + '%' }"></div>
            </div>
          </div>
        </div>

        <div class="info-cards">
          <div class="info-card">
            <ion-icon name="school-outline"></ion-icon>
            <div><h4>Total Students</h4><p>{{ stats.total_students || 0 }}</p></div>
          </div>
          <div class="info-card">
            <ion-icon name="briefcase-outline"></ion-icon>
            <div><h4>Total Offers</h4><p>{{ stats.active_offers || 0 }}</p></div>
          </div>
          <div class="info-card">
            <ion-icon name="document-text-outline"></ion-icon>
            <div><h4>Conventions Generated</h4><p>{{ stats.validated_count || 0 }}</p></div>
          </div>
        </div>
      </div>

      <!-- ==================== PENDING VALIDATIONS SECTION ==================== -->
      <div v-if="currentSection === 'validations'" class="validations-section animate-fade">
        <div class="section-header">
          <div>
            <h2 class="section-title">Pending Validations</h2>
            <p class="section-subtitle">Students accepted by companies waiting for your validation</p>
          </div>
          <span class="badge-count">{{ pendingPlacements.length }} pending</span>
        </div>
        
        <div v-if="loading" class="loading-state">
          <div class="spinner"></div>
          <p>Loading accepted students...</p>
        </div>

        <div v-else-if="pendingPlacements.length === 0" class="empty-state">
          <ion-icon name="checkmark-circle-outline" style="font-size: 48px;"></ion-icon>
          <h3>No pending validations</h3>
          <p>When companies accept students, they will appear here.</p>
        </div>

        <div v-else class="table-container">
          <table class="custom-table">
            <thead>
              <tr><th>Student</th><th>University / Speciality</th><th>Company</th><th>Internship</th><th>Period</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <tr v-for="item in pendingPlacements" :key="item.id">
                <td><strong>{{ item.student_name }}</strong><small>{{ item.student_email }}</small></td>
                <td>{{ item.student_university }}<small>{{ item.student_speciality }}</small></td>
                <td class="company-name">{{ item.company_name }}</td>
                <td class="offer-title"><strong>{{ item.offer_title }}</strong><small>{{ item.internship_type }}</small></td>
                <td class="period"><span>{{ item.start_date }}</span><span>→</span><span>{{ item.end_date }}</span></td>
                <td class="action-buttons">
                  <button @click="viewInternshipDetails(item)" class="btn-view-details" title="View Details">
                    <ion-icon name="eye-outline"></ion-icon> View
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- ==================== VALIDATED INTERNSHIPS SECTION ==================== -->
      <div v-if="currentSection === 'validated'" class="validated-section animate-fade">
        <h2 class="section-title">Validated Internships</h2>
        <p class="section-subtitle">Internships that have been validated and documents generated</p>
        
        <div v-if="validatedLoading" class="loading-state">
          <div class="spinner"></div>
          <p>Loading validated internships...</p>
        </div>

        <div v-else-if="validatedInternships.length === 0" class="empty-state">
          <ion-icon name="document-text-outline" style="font-size: 48px;"></ion-icon>
          <h3>No validated internships yet</h3>
          <p>When you validate internships, they will appear here.</p>
        </div>

        <div v-else class="table-container">
          <table class="custom-table">
            <thead><tr><th>Student</th><th>Company</th><th>Internship</th><th>Validation Date</th><th>Convention</th></tr></thead>
            <tbody>
              <tr v-for="item in validatedInternships" :key="item.id">
                <td><strong>{{ item.student_name }}</strong><small>{{ item.student_university }}</small></td>
                <td class="company-name">{{ item.company_name }}</td>
                <td>{{ item.offer_title }}</td>
                <td>{{ formatDate(item.validation_date) }}</td>
                <td>
                  <template v-if="item.has_documents">
                    <button @click="downloadConvention(item.id, 'pdf')" class="btn-download">
                      <ion-icon name="download-outline"></ion-icon> PDF
                    </button>
                    <button @click="downloadConvention(item.id, 'png')" class="btn-download">
                      <ion-icon name="download-outline"></ion-icon> PNG
                    </button>
                    <button @click="downloadConvention(item.id, 'docx')" class="btn-download">
                      <ion-icon name="download-outline"></ion-icon> Word
                    </button>
                  </template>
                  <span v-else class="no-cv">Not available</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- ==================== REJECTED APPLICATIONS SECTION ==================== -->
      <div v-if="currentSection === 'rejected'" class="rejected-section animate-fade">
        <h2 class="section-title">Rejected Applications</h2>
        <p class="section-subtitle">Applications that have been rejected by admin</p>
        
        <div v-if="rejectedLoading" class="loading-state">
          <div class="spinner"></div>
          <p>Loading rejected applications...</p>
        </div>

        <div v-else-if="rejectedApplications.length === 0" class="empty-state">
          <ion-icon name="close-circle-outline" style="font-size: 48px;"></ion-icon>
          <h3>No rejected applications</h3>
          <p>Applications rejected by admin will appear here.</p>
        </div>

        <div v-else class="table-container">
          <table class="custom-table">
            <thead><tr><th>Student</th><th>University / Speciality</th><th>Company</th><th>Internship</th><th>Period</th><th>Rejection Reason</th><th>Action</th></tr></thead>
            <tbody>
              <tr v-for="item in rejectedApplications" :key="item.id">
                <td><strong>{{ item.student_name }}</strong><small>{{ item.student_email }}</small></td>
                <td>{{ item.student_university }}<small>{{ item.student_speciality }}</small></td>
                <td class="company-name">{{ item.company_name }}</td>
                <td class="offer-title"><strong>{{ item.offer_title }}</strong><small>{{ item.internship_type }}</small></td>
                <td class="period"><span>{{ item.start_date }}</span><span>→</span><span>{{ item.end_date }}</span></td>
                <td><span class="reason-text">{{ item.rejection_reason || 'No reason provided' }}</span></td>
                <td>
                  <button @click="viewInternshipDetails(item)" class="btn-view-details" title="View Details">
                    <ion-icon name="eye-outline"></ion-icon> View
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </main>

    <!-- ==================== INTERNSHIP DETAILS MODAL ==================== -->
    <div v-if="showDetailsModal" class="modal-overlay" @click.self="closeDetailsModal">
      <div class="modal-container details-modal">
        <div class="modal-header">
          <h3><ion-icon name="document-text-outline"></ion-icon> Internship Details</h3>
          <button @click="closeDetailsModal" class="modal-close">×</button>
        </div>
        <div class="modal-body details-modal-body">
          <div class="details-two-columns">
            <div class="details-left-pane">
              <div class="details-card">
                <div class="details-card-header"><ion-icon name="person-circle-outline"></ion-icon><h4>Student Information</h4></div>
                <div class="details-card-content">
                  <div class="detail-row"><span class="detail-label">Full Name:</span><span class="detail-value">{{ selectedItem?.student_name }}</span></div>
                  <div class="detail-row"><span class="detail-label">Email:</span><span class="detail-value">{{ selectedItem?.student_email }}</span></div>
                  <div class="detail-row"><span class="detail-label">Phone:</span><span class="detail-value">{{ selectedItem?.student_phone || 'Not provided' }}</span></div>
                  <div class="detail-row"><span class="detail-label">University:</span><span class="detail-value">{{ selectedItem?.student_university }}</span></div>
                  <div class="detail-row"><span class="detail-label">Speciality:</span><span class="detail-value">{{ selectedItem?.student_speciality }}</span></div>
                  <div class="detail-row"><span class="detail-label">Level:</span><span class="detail-value">{{ selectedItem?.student_level || 'N/A' }}</span></div>
            
                </div>
              </div>
              <div class="details-card">
                <div class="details-card-header"><ion-icon name="business-outline"></ion-icon><h4>Company Information</h4></div>
                <div class="details-card-content">
                  <div class="detail-row"><span class="detail-label">Company Name:</span><span class="detail-value">{{ selectedItem?.company_name }}</span></div>
                  <div class="detail-row"><span class="detail-label">Location:</span><span class="detail-value">{{ selectedItem?.company_location || 'Not specified' }}</span></div>
                  <div class="detail-row"><span class="detail-label">Wilaya:</span><span class="detail-value">{{ selectedItem?.wilaya }}</span></div>
                </div>
              </div>
            </div>
            <div class="details-right-pane">
              <div class="details-card">
                <div class="details-card-header"><ion-icon name="briefcase-outline"></ion-icon><h4>Internship Details</h4></div>
                <div class="details-card-content">
                  <div class="detail-row"><span class="detail-label">Offer Title:</span><span class="detail-value">{{ selectedItem?.offer_title }}</span></div>
                  <div class="detail-row"><span class="detail-label">Internship Type:</span><span class="detail-value">{{ selectedItem?.internship_type }}</span></div>
                  <div class="detail-row"><span class="detail-label">Period:</span><span class="detail-value">{{ selectedItem?.start_date }} → {{ selectedItem?.end_date }}</span></div>
                  <div class="detail-row full-width"><span class="detail-label">Description:</span><div class="detail-value description-text">{{ selectedItem?.offer_description || 'No description provided' }}</div></div>
                </div>
              </div>
            </div>
          </div>

          <div v-if="showRejectReason" class="rejection-section">
            <div class="details-card rejection-card">
              <div class="details-card-header rejection-header"><ion-icon name="flag-outline"></ion-icon><h4>Rejection Reason</h4></div>
              <div class="details-card-content">
                <textarea v-model="rejectionReason" class="rejection-textarea" placeholder="Please provide a reason for rejecting this application..." rows="3"></textarea>
                <div class="rejection-actions">
                  <button @click="cancelReject" class="btn-cancel-reject"><ion-icon name="arrow-back-outline"></ion-icon> Back</button>
                  <button @click="confirmReject" class="btn-confirm-reject" :disabled="rejecting">
                    <span v-if="rejecting"><span class="spinner-small"></span> Processing...</span>
                    <span v-else><ion-icon name="checkmark-outline"></ion-icon> Confirm Rejection</span>
                  </button>
                </div>
              </div>
            </div>
          </div>

          <div v-if="!showRejectReason" class="details-actions">
            <button @click="validateAndGenerate(selectedItem?.application_id)" class="btn-validate-details" :disabled="processingId === selectedItem?.id">
              <ion-icon name="checkmark-done-outline"></ion-icon>
              <span v-if="processingId === selectedItem?.id"><span class="spinner-small"></span> Processing...</span>
              <span v-else>Validate & Generate Convention</span>
            </button>
            <button @click="showRejectForm" class="btn-reject-details">
              <ion-icon name="close-outline"></ion-icon> Reject Application
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ==================== CV MODAL ==================== -->
    <div v-if="showCVModal" class="modal-overlay" @click.self="showCVModal = false">
      <div class="modal-container">
        <div class="modal-header"><h3><ion-icon name="document-text-outline"></ion-icon> Student CV</h3><button @click="showCVModal = false" class="modal-close">×</button></div>
        <div class="modal-body"><iframe :src="cvUrl" class="pdf-viewer"></iframe></div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';

// ==================== STATE ====================
const currentSection = ref('stats');
const stats = ref({
  placed_count: 0,
  unplaced_count: 0,
  validated_count: 0,
  total_students: 0,
  active_companies: 0,
  active_offers: 0
});
const pendingPlacements = ref([]);
const validatedInternships = ref([]);
const rejectedApplications = ref([]);
const loading = ref(false);
const validatedLoading = ref(false);
const rejectedLoading = ref(false);
const processingId = ref(null);
const rejecting = ref(false);
const showCVModal = ref(false);
const showDetailsModal = ref(false);
const showRejectReason = ref(false);
const cvUrl = ref('');
const selectedItem = ref(null);
const rejectionReason = ref('');

// ==================== COMPUTED ====================
const placementPercentage = computed(() => {
  if (stats.value.total_students === 0) return 0;
  return (stats.value.placed_count / stats.value.total_students) * 100;
});

// ==================== API CONFIG ====================
const getToken = () => localStorage.getItem('token');
const getConfig = () => ({
  headers: { 
    Authorization: `Bearer ${getToken()}`,
    'Content-Type': 'application/json'
  }
});

// ==================== FETCH FUNCTIONS ====================
const fetchStats = async () => {
  try {
    const response = await axios.get('http://127.0.0.1:8000/api/admin/stats', getConfig());
    stats.value = response.data;
    console.log('Stats loaded:', stats.value);
  } catch (error) {
    console.error('Error fetching stats:', error);
    if (error.response?.status === 401) logout();
  }
};

const fetchPendingPlacements = async () => {
  loading.value = true;
  try {
    const response = await axios.get('http://127.0.0.1:8000/api/admin/pending-placements', getConfig());
    pendingPlacements.value = response.data;
    console.log('Pending placements loaded:', pendingPlacements.value.length);
  } catch (error) {
    console.error('Error fetching pending placements:', error);
    if (error.response?.status === 401) logout();
  } finally {
    loading.value = false;
  }
};

const fetchValidatedInternships = async () => {
  validatedLoading.value = true;
  try {
    const response = await axios.get('http://127.0.0.1:8000/api/admin/validated-internships', getConfig());
    validatedInternships.value = response.data;
    console.log('Validated internships loaded:', validatedInternships.value.length);
  } catch (error) {
    console.error('Error fetching validated internships:', error);
  } finally {
    validatedLoading.value = false;
  }
};

const fetchRejectedApplications = async () => {
  rejectedLoading.value = true;
  try {
    const response = await axios.get('http://127.0.0.1:8000/api/admin/rejected-applications', getConfig());
    rejectedApplications.value = response.data;
    console.log('Rejected applications loaded:', rejectedApplications.value.length);
  } catch (error) {
    console.error('Error fetching rejected applications:', error);
  } finally {
    rejectedLoading.value = false;
  }
};

// ==================== ACTIONS ====================
const viewInternshipDetails = (item) => {
  selectedItem.value = item;
  showRejectReason.value = false;
  rejectionReason.value = '';
  showDetailsModal.value = true;
};

const closeDetailsModal = () => {
  showDetailsModal.value = false;
  showRejectReason.value = false;
  selectedItem.value = null;
  rejectionReason.value = '';
};

const showRejectForm = () => {
  showRejectReason.value = true;
};

const cancelReject = () => {
  showRejectReason.value = false;
  rejectionReason.value = '';
};

const confirmReject = async () => {
  if (!selectedItem.value) return;
  
  rejecting.value = true;
  try {
    const response = await axios.post(
      `http://127.0.0.1:8000/api/admin/reject-application/${selectedItem.value.application_id}`,
      { rejection_reason: rejectionReason.value },
      getConfig()
    );
    
    if (response.data.success) {
      alert('Application rejected successfully!');
      closeDetailsModal();
      await fetchPendingPlacements();
      await fetchStats();
      await fetchRejectedApplications();
    } else {
      alert('Error: ' + response.data.message);
    }
  } catch (error) {
    console.error('Error:', error);
    alert('An error occurred: ' + (error.response?.data?.message || error.message));
  } finally {
    rejecting.value = false;
  }
};

const validateAndGenerate = async (applicationId) => {
  processingId.value = applicationId;
  try {
    const response = await axios.post(
      `http://127.0.0.1:8000/api/admin/validate-and-generate/${applicationId}`,
      {},
      getConfig()
    );
    
    if (response.data.success) {
      if (response.data.convention_url) {
        window.open(response.data.convention_url, '_blank');
      }
      alert('Convention de Stage generated successfully!');
      closeDetailsModal();
      await fetchStats();
      await fetchPendingPlacements();
      await fetchValidatedInternships();
    } else {
      alert('Error: ' + response.data.message);
    }
  } catch (error) {
    console.error('Error:', error);
    alert('An error occurred: ' + (error.response?.data?.message || error.message));
  } finally {
    processingId.value = null;
  }
};

const downloadConvention = async (internshipId, format = 'pdf') => {
  try {
    const token = getToken();
    if (!token) {
      alert('Session expired. Please login again.');
      logout();
      return;
    }

    const mimeTypes = {
      pdf: 'application/pdf',
      png: 'image/png',
      docx: 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
    };

    const extensions = {
      pdf: 'pdf',
      png: 'png',
      docx: 'docx'
    };

    if (!mimeTypes[format]) {
      throw new Error('Unsupported convention format');
    }

    const response = await fetch(
      `http://127.0.0.1:8000/api/internships/${internshipId}/convention/export?format=${format}`,
      {
        method: 'GET',
        headers: {
          'Authorization': `Bearer ${token}`,
          'Accept': mimeTypes[format]
        }
      }
    );

    if (!response.ok) {
      let errorMessage = 'Download failed';
      try {
        const errorData = await response.json();
        errorMessage = errorData.message || errorMessage;
      } catch (_) {
        // Keep the default message when the server response is not JSON.
      }
      throw new Error(errorMessage);
    }

    const blob = await response.blob();
    const url = window.URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `convention_stage_${internshipId}.${extensions[format]}`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    window.setTimeout(() => window.URL.revokeObjectURL(url), 1000);
    console.log(`${format.toUpperCase()} convention downloaded successfully`);
  } catch (error) {
    console.error('Error downloading:', error);
    alert('Error downloading file: ' + error.message);
  }
};

const viewCV = (url) => {
  cvUrl.value = url;
  showCVModal.value = true;
};

const formatDate = (date) => {
  if (!date) return 'N/A';
  return new Date(date).toLocaleDateString('en-US');
};

const logout = () => {
  localStorage.clear();
  window.location.href = '/';
};

// ==================== LIFECYCLE ====================
onMounted(() => {
  const token = getToken();
  if (!token) {
    window.location.href = '/';
    return;
  }
  fetchStats();
  fetchPendingPlacements();
  fetchValidatedInternships();
  fetchRejectedApplications();
});
</script>

<style scoped>
/* جميع الستايلات كما هي دون تغيير */
.dashboard-wrapper { display: flex; min-height: 100vh; background: #fdfaf5; font-family: 'Inter', 'Segoe UI', sans-serif; }
.sidebar { width: 280px; background: white; border-right: 1px solid #f3eee1; padding: 30px 20px; display: flex; flex-direction: column; position: fixed; height: 100vh; overflow-y: auto; z-index: 100; }
.logo-section { text-align: center; margin-bottom: 40px; }
.logo { color: #5a513d; font-weight: 800; font-size: 1.8rem; margin-bottom: 5px; }
.logo-gold { color: #c5a059; }
.badge-admin { background: #5a513d; color: white; padding: 4px 12px; border-radius: 50px; font-size: 0.6rem; display: inline-block; }
.menu { display: flex; flex-direction: column; gap: 8px; flex: 1; }
.menu-btn { display: flex; align-items: center; gap: 12px; padding: 12px 16px; background: none; border: none; border-radius: 12px; color: #a0957f; font-weight: 600; cursor: pointer; transition: all 0.3s; width: 100%; text-align: left; }
.menu-btn.active { background: #fdfaf5; color: #5a513d; box-shadow: inset 0 0 0 1px #f3eee1; }
.menu-btn:hover:not(.logout) { background: #fdfaf5; color: #5a513d; }
.logout { margin-top: auto; color: #e53e3e; }
.logout:hover { background: #fff5f5; }
.badge { background: #c5a059; color: white; border-radius: 50%; min-width: 22px; height: 22px; display: inline-flex; align-items: center; justify-content: center; font-size: 11px; margin-left: auto; padding: 0 6px; }
.main-content { flex: 1; margin-left: 280px; padding: 30px; overflow-y: auto; min-height: 100vh; }
.section-title { color: #5a513d; font-size: 1.8rem; font-weight: 700; margin-bottom: 5px; }
.section-subtitle { color: #a0957f; margin-bottom: 25px; }
.section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
.badge-count { background: #5a513d; color: white; padding: 6px 18px; border-radius: 50px; font-size: 0.85rem; font-weight: 600; }
.stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 30px; }
.stat-card { background: white; padding: 20px; border-radius: 20px; display: flex; align-items: center; gap: 15px; transition: transform 0.3s; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
.stat-card:hover { transform: translateY(-5px); }
.stat-card-green { border-left: 4px solid #2e7d32; }
.stat-card-orange { border-left: 4px solid #ed6c02; }
.stat-card-gold { border-left: 4px solid #c5a059; }
.stat-card-brown { border-left: 4px solid #5a513d; }
.stat-icon { width: 55px; height: 55px; background: #fdfaf5; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.6rem; color: #5a513d; }
.stat-value { font-size: 1.8rem; font-weight: 800; color: #5a513d; margin: 0; }
.stat-label { font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: #a0957f; margin: 0; }
.stat-info small { font-size: 0.7rem; color: #c5a059; }
.progress-container { background: white; padding: 20px; border-radius: 20px; margin-bottom: 30px; }
.progress-title { color: #5a513d; margin-bottom: 15px; }
.progress-bar-wrapper { margin-top: 10px; }
.progress-label { display: flex; justify-content: space-between; font-size: 0.85rem; margin-bottom: 8px; color: #5a513d; }
.progress-bar-bg { height: 10px; background: #f0e6d6; border-radius: 10px; overflow: hidden; }
.progress-bar-fill { height: 100%; background: #c5a059; border-radius: 10px; transition: width 0.5s ease; }
.info-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; }
.info-card { background: white; padding: 15px 20px; border-radius: 15px; display: flex; align-items: center; gap: 15px; }
.info-card ion-icon { font-size: 28px; color: #c5a059; }
.info-card h4 { font-size: 0.75rem; color: #a0957f; margin: 0; }
.info-card p { font-size: 1.3rem; font-weight: bold; color: #5a513d; margin: 0; }
.table-container { background: white; border-radius: 20px; border: 1px solid #f3eee1; overflow: auto; overflow-x: auto; }
.custom-table { width: 100%; border-collapse: collapse; min-width: 800px; }
.custom-table th { text-align: left; padding: 15px; background: #fdfaf5; color: #a0957f; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; border-bottom: 1px solid #f3eee1; }
.custom-table td { padding: 15px; border-bottom: 1px solid #f8f5f0; vertical-align: middle; font-size: 0.85rem; }
.custom-table td strong { display: block; color: #5a513d; font-weight: 700; }
.custom-table td small { font-size: 0.7rem; color: #a0957f; }
.custom-table tr:hover { background: #fefdf9; }
.company-name { font-weight: 600; color: #5a513d; }
.offer-title strong { display: block; color: #5a513d; }
.offer-title small { font-size: 0.7rem; color: #c5a059; }
.period { display: flex; flex-direction: column; gap: 2px; }
.period span:first-child, .period span:last-child { font-size: 0.75rem; }
.period span:nth-child(2) { font-size: 0.7rem; color: #c5a059; }
.action-buttons { display: flex; gap: 8px; }
.reason-text { font-size: 0.75rem; color: #e53e3e; font-style: italic; max-width: 200px; display: block; }
.btn-view-details { background: transparent; border: 1px solid #c5a059; color: #c5a059; padding: 5px 12px; border-radius: 50px; font-size: 0.7rem; cursor: pointer; transition: all 0.3s; display: inline-flex; align-items: center; gap: 5px; }
.btn-view-details:hover { background: #c5a059; color: white; }
.btn-download { background: transparent; border: 1px solid #2e7d32; color: #2e7d32; padding: 5px 12px; border-radius: 50px; font-size: 0.7rem; cursor: pointer; transition: all 0.3s; display: inline-flex; align-items: center; gap: 5px; }
.btn-download:hover { background: #2e7d32; color: white; }
.btn-view-cv { background: #fdfaf5; border: 1px solid #c5a059; color: #c5a059; padding: 4px 10px; border-radius: 50px; font-size: 0.7rem; cursor: pointer; transition: all 0.3s; display: inline-flex; align-items: center; gap: 5px; }
.btn-view-cv:hover { background: #c5a059; color: white; }
.no-cv { color: #a0957f; font-size: 0.7rem; }
.details-modal { width: 800px; max-width: 90vw; max-height: 85vh; }
.details-modal-body { padding: 20px; overflow-y: auto; }
.details-two-columns { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
.details-left-pane, .details-right-pane { display: flex; flex-direction: column; gap: 20px; }
.details-card { background: #fefdf9; border: 1px solid #f3eee1; border-radius: 16px; overflow: hidden; }
.details-card-header { display: flex; align-items: center; gap: 10px; padding: 12px 16px; background: #fdfaf5; border-bottom: 1px solid #f3eee1; }
.details-card-header ion-icon { font-size: 1.3rem; color: #c5a059; }
.details-card-header h4 { margin: 0; color: #5a513d; font-size: 1rem; font-weight: 700; }
.details-card-content { padding: 16px; }
.detail-row { display: flex; margin-bottom: 12px; font-size: 0.85rem; }
.detail-row.full-width { flex-direction: column; }
.detail-label { width: 100px; font-weight: 600; color: #a0957f; }
.detail-value { flex: 1; color: #5a513d; }
.description-text { margin-top: 8px; line-height: 1.5; }
.rejection-section { margin-top: 20px; }
.rejection-card { border-color: #ffcdd2; background: #fff5f5; }
.rejection-header { background: #ffebee; border-bottom-color: #ffcdd2; }
.rejection-header ion-icon { color: #e53e3e; }
.rejection-header h4 { color: #e53e3e; }
.rejection-textarea { width: 100%; padding: 12px; border: 1px solid #ffcdd2; border-radius: 12px; font-family: inherit; font-size: 0.85rem; resize: vertical; outline: none; transition: all 0.3s; }
.rejection-textarea:focus { border-color: #e53e3e; box-shadow: 0 0 0 2px rgba(229, 62, 62, 0.1); }
.rejection-actions { display: flex; gap: 12px; margin-top: 15px; justify-content: flex-end; }
.btn-cancel-reject { background: #f5f5f5; border: 1px solid #f3eee1; color: #a0957f; padding: 8px 20px; border-radius: 50px; font-weight: 600; font-size: 0.8rem; cursor: pointer; transition: all 0.3s; display: inline-flex; align-items: center; gap: 8px; }
.btn-cancel-reject:hover { background: #f3eee1; }
.btn-confirm-reject { background: #e53e3e; color: white; border: none; padding: 8px 20px; border-radius: 50px; font-weight: 600; font-size: 0.8rem; cursor: pointer; transition: all 0.3s; display: inline-flex; align-items: center; gap: 8px; }
.btn-confirm-reject:hover:not(:disabled) { background: #c62828; transform: translateY(-2px); }
.btn-confirm-reject:disabled { opacity: 0.6; cursor: not-allowed; }
.details-actions { display: flex; gap: 12px; margin-top: 20px; padding-top: 20px; border-top: 1px solid #f3eee1; }
.btn-validate-details { flex: 1; background: #5a513d; color: white; border: none; padding: 10px 20px; border-radius: 50px; font-weight: 600; font-size: 0.85rem; cursor: pointer; transition: all 0.3s; display: inline-flex; align-items: center; justify-content: center; gap: 8px; }
.btn-validate-details:hover:not(:disabled) { background: #c5a059; transform: translateY(-2px); }
.btn-validate-details:disabled { opacity: 0.6; cursor: not-allowed; }
.btn-reject-details { flex: 1; background: #fff5f5; border: 1px solid #ffcdd2; color: #e53e3e; padding: 10px 20px; border-radius: 50px; font-weight: 600; font-size: 0.85rem; cursor: pointer; transition: all 0.3s; display: inline-flex; align-items: center; justify-content: center; gap: 8px; }
.btn-reject-details:hover { background: #ffebee; transform: translateY(-2px); }
.loading-state, .empty-state { text-align: center; padding: 60px; background: white; border-radius: 20px; }
.spinner { width: 40px; height: 40px; border: 3px solid #f0e6d6; border-top-color: #c5a059; border-radius: 50%; animation: spin 1s linear infinite; margin: 0 auto 15px; }
.spinner-small { display: inline-block; width: 12px; height: 12px; border: 2px solid white; border-top-color: transparent; border-radius: 50%; animation: spin 0.6s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }
.empty-state ion-icon { color: #c5a059; margin-bottom: 15px; }
.empty-state h3 { color: #5a513d; margin-bottom: 5px; }
.empty-state p { color: #a0957f; }
.modal-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(90, 81, 61, 0.5); backdrop-filter: blur(5px); display: flex; align-items: center; justify-content: center; z-index: 1000; }
.modal-container { background: white; border-radius: 24px; overflow: hidden; display: flex; flex-direction: column; animation: slideUp 0.3s ease-out; }
.modal-header { display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; background: #5a513d; color: white; }
.modal-header h3 { display: flex; align-items: center; gap: 10px; margin: 0; }
.modal-close { background: rgba(255,255,255,0.2); border: none; color: white; font-size: 1.5rem; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; }
.modal-close:hover { background: rgba(255,255,255,0.3); }
.modal-body { flex: 1; background: white; }
.pdf-viewer { width: 100%; height: 100%; border: none; }
@keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
.animate-fade { animation: fadeIn 0.4s ease-in-out; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
@media (max-width: 992px) {
  .sidebar { width: 80px; padding: 20px 10px; }
  .logo-section h1, .logo-section .badge-admin, .menu-btn span { display: none; }
  .menu-btn { justify-content: center; padding: 12px; }
  .menu-btn ion-icon { font-size: 1.4rem; margin: 0; }
  .main-content { margin-left: 80px; padding: 20px; }
  .stats-grid { grid-template-columns: 1fr; }
  .details-two-columns { grid-template-columns: 1fr; }
  .details-modal { width: 95vw; }
  .details-actions { flex-direction: column; }
}
@media (max-width: 768px) {
  .custom-table { font-size: 0.75rem; }
  .custom-table th, .custom-table td { padding: 10px; }
  .action-buttons { flex-direction: column; gap: 5px; }
  .modal-container { width: 95vw; height: 90vh; }
}
</style>