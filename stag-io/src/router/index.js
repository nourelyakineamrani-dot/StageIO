import { createRouter, createWebHistory } from 'vue-router'
import LoginView from '../components/LoginView.vue'
import RegisterView from '../components/RegisterView.vue'
import StudentDashboard from '../components/StudentDashboard.vue'
import CompanyDashboard from '../components/CompanyDashboard.vue'
import StudentCV from '../components/StudentCV.vue'
import MyApplications from '../components/MyApplications.vue'
import AdminDashboard from '../components/AdminDashboard.vue'

const routes = [
  { path: '/', name: 'Login', component: LoginView },
  { path: '/register', name: 'Register', component: RegisterView },
  { path: '/company-dashboard', name: 'CompanyDashboard', component: CompanyDashboard },
  { path: '/student-dashboard', name: 'StudentDashboard', component: StudentDashboard },
  { path: '/create-cv', name: 'StudentCV', component: StudentCV },
  { path: '/applications', name: 'MyApplications', component: MyApplications },
  { path: '/admin-dashboard', name: 'AdminDashboard', component: AdminDashboard }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

// إضافة حماية المسارات بناءً على الرتبة (Role Protection)
router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('token');
  const role = localStorage.getItem('role');

  // إذا كان المستخدم غير مسجل دخول ويحاول دخول صفحات داخلية
  if (to.path !== '/' && to.path !== '/register' && !token) {
    return next('/');
  }

  // منع الطالب من دخول لوحة الإدارة أو الشركة
  if (role === 'student' && (to.path === '/admin-dashboard' || to.path === '/company-dashboard')) {
    return next('/student-dashboard');
  }

  // منع الشركة من دخول لوحة الإدارة أو الطالب
  if (role === 'company' && (to.path === '/admin-dashboard' || to.path === '/student-dashboard')) {
    return next('/company-dashboard');
  }

  // منع الإدارة من دخول لوحات الطلاب أو الشركات
  if (role === 'admin' && (to.path === '/student-dashboard' || to.path === '/company-dashboard')) {
    return next('/admin-dashboard');
  }

  next();
})

export default router