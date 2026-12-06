<template>
  <div class="applications-container">
    <div class="header">
      <h2>My Applications</h2>
      <p>Track the status of your internship requests</p>
    </div>

    <div class="app-list">
      <div v-if="loading" class="loading-state">
        <ion-icon name="sync-outline" class="spinner"></ion-icon>
        <p>Fetching your applications...</p>
      </div>

      <div v-else-if="applications.length === 0" class="no-data">
        <ion-icon name="file-tray-outline"></ion-icon>
        <p>You haven't applied to any internships yet.</p>
        <router-link to="/student-dashboard" class="browse-link">
          Browse Internships →
        </router-link>
      </div>

      <div v-else v-for="app in applications" :key="app.id" class="app-item">
        <div class="company-info">
          <h3>{{ app.offer_title }}</h3>
          <span>{{ app.company_name }}</span>
          <small class="applied-date">Applied: {{ formatDate(app.applied_at) }}</small>
        </div>

        <div class="status-container">
          <span :class="['status-badge', getStatusClass(app.status)]">
            {{ getStatusText(app.status) }}
          </span>

          <!-- ✅ عرض سبب الرفض إذا كان الطلب مرفوضاً -->
          <div v-if="app.status === 'rejected' && app.rejection_reason" class="rejection-reason">
            <ion-icon name="alert-circle-outline"></ion-icon>
            <span>Reason: {{ app.rejection_reason }}</span>
          </div>

          <!-- 🗑️ زر سحب الطلب - يظهر فقط للطلبات pending أو accepted (لم يتم توثيقها بعد) -->
          <button 
            v-if="app.status === 'pending' || app.status === 'accepted'" 
            @click="withdrawApplication(app.id)" 
            class="btn-withdraw"
            :disabled="withdrawingId === app.id"
          >
            <ion-icon name="arrow-undo-outline"></ion-icon>
            {{ withdrawingId === app.id ? 'Withdrawing...' : 'Withdraw Application' }}
          </button>

          <!-- زر تحميل الاتفاقية - يظهر فقط عند قبول الطالب وتوثيقه -->
          <button 
            v-if="app.status === 'validated' && app.has_convention" 
            @click="downloadConvention(app.id)" 
            class="btn-doc"
          >
            <ion-icon name="download-outline"></ion-icon>
            Download Convention
          </button>
          
          <!-- رسالة انتظار التوثيق -->
          <span v-else-if="app.status === 'accepted'" class="waiting-msg">
            <ion-icon name="time-outline"></ion-icon>
            Waiting for admin validation
          </span>
        </div>
      </div>
    </div>

    <router-link :to="{ name: 'StudentDashboard' }" class="btn-back-main">
      <ion-icon name="arrow-back-outline"></ion-icon> Return to Dashboard
    </router-link>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const applications = ref([]);
const loading = ref(true);
const withdrawingId = ref(null);

const getConfig = () => ({
  headers: { 
    Authorization: `Bearer ${localStorage.getItem('token')}`,
    Accept: 'application/json'
  }
});

const fetchMyApplications = async () => {
  loading.value = true;
  try {
    const response = await axios.get('http://127.0.0.1:8000/api/student/applications', getConfig());
    applications.value = response.data;
    console.log('Applications loaded:', applications.value);
  } catch (error) {
    console.error("Error fetching applications:", error);
    if (error.response?.status === 401) {
      localStorage.clear();
      window.location.href = '/';
    }
  } finally {
    loading.value = false;
  }
};

// 🗑️ دالة سحب الطلب
const withdrawApplication = async (applicationId) => {
  if (!confirm('Are you sure you want to withdraw this application? This action cannot be undone.')) {
    return;
  }
  
  withdrawingId.value = applicationId;
  try {
    const response = await axios.delete(
      `http://127.0.0.1:8000/api/student/applications/${applicationId}/withdraw`,
      getConfig()
    );
    
    if (response.data.success) {
      alert('Application withdrawn successfully!');
      await fetchMyApplications(); // Refresh the list
    } else {
      alert('Error: ' + (response.data.message || 'Failed to withdraw application'));
    }
  } catch (error) {
    console.error('Error withdrawing application:', error);
    alert('Error: ' + (error.response?.data?.message || error.message));
  } finally {
    withdrawingId.value = null;
  }
};

const downloadConvention = async (applicationId) => {
  try {
    const token = localStorage.getItem('token');
    if (!token) {
      alert('Session expired. Please login again.');
      window.location.href = '/';
      return;
    }
    
    const response = await fetch(`http://127.0.0.1:8000/api/student/download-convention/${applicationId}`, {
      method: 'GET',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/pdf'
      }
    });
    
    if (!response.ok) {
      const errorData = await response.json();
      throw new Error(errorData.message || 'Download failed');
    }
    
    const blob = await response.blob();
    const url = window.URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `convention_stage_${applicationId}.pdf`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    window.URL.revokeObjectURL(url);
    
    console.log('Convention downloaded successfully');
    
  } catch (error) {
    console.error('Error downloading convention:', error);
    alert('Error downloading: ' + error.message);
  }
};

const getStatusClass = (status) => {
  switch (status?.toLowerCase()) {
    case 'accepted':
      return 'accepted';
    case 'rejected':
      return 'rejected';
    case 'validated':
      return 'validated';
    default:
      return 'pending';
  }
};

const getStatusText = (status) => {
  switch (status?.toLowerCase()) {
    case 'accepted':
      return 'Accepted by Company';
    case 'rejected':
      return 'Rejected';
    case 'validated':
      return 'Validated ✓';
    default:
      return 'Pending';
  }
};

const formatDate = (date) => {
  if (!date) return 'N/A';
  return new Date(date).toLocaleDateString('en-GB', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric'
  });
};

onMounted(() => {
  const token = localStorage.getItem('token');
  if (!token) {
    window.location.href = '/';
    return;
  }
  fetchMyApplications();
});
</script>

<style scoped>
.applications-container { 
  padding: 60px 20px; 
  max-width: 950px; 
  margin: 0 auto; 
  font-family: 'Segoe UI', sans-serif;
  min-height: 100vh;
}

/* Header */
.header {
  text-align: center;
  margin-bottom: 40px;
}

.header h2 {
  font-size: 2.2rem;
  color: #3e3a2f;
  margin-bottom: 8px;
  font-weight: 700;
}

.header p {
  color: #9c8f7a;
  font-size: 1rem;
}

/* App Card */
.app-item { 
  display: flex; 
  justify-content: space-between; 
  align-items: center;
  padding: 22px 30px; 
  margin-bottom: 20px;
  background: rgba(255, 255, 255, 0.8);
  backdrop-filter: blur(12px);
  border-radius: 20px;
  border: 1px solid rgba(255,255,255,0.4);
  box-shadow: 0 10px 30px rgba(0,0,0,0.04);
  transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.app-item:hover {
  transform: translateY(-8px);
  box-shadow: 0 15px 40px rgba(0,0,0,0.08);
  background: rgba(255, 255, 255, 0.95);
}

/* Company Info */
.company-info h3 {
  margin: 0;
  font-size: 1.25rem;
  color: #2f2b22;
  font-weight: 600;
}

.company-info span {
  font-size: 0.95rem;
  color: #a79a84;
  margin-top: 4px;
  display: block;
}

.applied-date {
  font-size: 0.7rem;
  color: #7a6b50;
  margin-top: 5px;
  display: block;
}

/* Status */
.status-container {
  display: flex;
  align-items: center;
  gap: 15px;
  flex-wrap: wrap;
  justify-content: flex-end;
}

.status-badge { 
  padding: 8px 20px; 
  border-radius: 50px; 
  font-size: 0.8rem; 
  font-weight: 700;
  letter-spacing: 0.6px;
  text-transform: uppercase;
}

/* Status Colors */
.status-badge.pending { 
  background: rgba(255, 152, 0, 0.12); 
  color: #7a6b50; 
}

.status-badge.accepted { 
  background: rgba(33, 150, 243, 0.12); 
  color: #2196f3; 
}

.status-badge.rejected { 
  background: rgba(231, 76, 60, 0.12); 
  color: #e74c3c; 
}

.status-badge.validated { 
  background: rgba(76, 175, 80, 0.12); 
  color: #27ae60; 
}

/* ✅ سبب الرفض */
.rejection-reason {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 6px 14px;
  background: rgba(231, 76, 60, 0.08);
  color: #e74c3c;
  border-radius: 50px;
  font-size: 0.7rem;
  font-weight: 500;
  max-width: 250px;
}

.rejection-reason ion-icon {
  font-size: 1rem;
  flex-shrink: 0;
}

.rejection-reason span {
  white-space: normal;
  word-break: break-word;
}

/* 🗑️ زر سحب الطلب - جديد */
.btn-withdraw { 
  background: linear-gradient(135deg, #7a6b50, #897c63);
  color: white; 
  border: none; 
  border-radius: 10px; 
  padding: 10px 20px; 
  cursor: pointer;
  font-size: 0.85rem;
  font-weight: 600;
  transition: all 0.3s ease;
  display: inline-flex;
  align-items: center;
  gap: 8px;
}

.btn-withdraw:hover:not(:disabled) {
  background: linear-gradient(135deg, #7a6b50, #7a6b50);
  transform: scale(1.02);
}

.btn-withdraw:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

/* Button Download Convention */
.btn-doc { 
  background: linear-gradient(135deg, #5a513d, #7a6b50);
  color: white; 
  border: none; 
  border-radius: 10px; 
  padding: 10px 20px; 
  cursor: pointer;
  font-size: 0.85rem;
  font-weight: 600;
  transition: all 0.3s ease;
  box-shadow: 0 4px 12px rgba(90,81,61,0.3);
  display: inline-flex;
  align-items: center;
  gap: 8px;
}

.btn-doc:hover {
  background: linear-gradient(135deg, #7a6b50, #5a513d);
  transform: scale(1.02);
}

.waiting-msg {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 8px 15px;
  background: #d3c596;
  color: #f7f5f2;
  border-radius: 50px;
  font-size: 0.75rem;
  font-weight: 600;
}

/* Loading & No Data */
.loading-state, .no-data {
  text-align: center;
  padding: 60px;
  color: #9c8f7a;
}

.loading-state ion-icon, .no-data ion-icon {
  font-size: 3rem;
  margin-bottom: 15px;
}

.spinner {
  animation: rotate 2s linear infinite;
}

.browse-link {
  display: inline-block;
  margin-top: 15px;
  color: #7a6b50;
  text-decoration: none;
  font-weight: 600;
}

.browse-link:hover {
  text-decoration: underline;
}

@keyframes rotate {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

/* Back Button */
.btn-back-main { 
  display: inline-flex;
  align-items: center;
  gap: 8px;
  margin-top: 40px; 
  color: #c2af9b; 
  text-decoration: none; 
  font-weight: bold;
  font-size: 1rem;
  transition: all 0.3s ease;
}

.btn-back-main:hover {
  color: #8c7a58;
  transform: translateX(-5px);
}

/* Responsive */
@media (max-width: 768px) {
  .app-item {
    flex-direction: column;
    text-align: center;
    gap: 15px;
  }
  
  .status-container {
    justify-content: center;
    flex-direction: column;
    align-items: stretch;
  }
  
  .rejection-reason {
    max-width: 100%;
    justify-content: center;
  }
  
  .header h2 {
    font-size: 1.6rem;
  }
}
</style>