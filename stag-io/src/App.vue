<template>
  <router-view />
</template>

<script setup>
// هنا يتم تحميل المكونات وتوزيعها تلقائياً
</script>

<style>
/* التنسيقات العامة للمشروع بالكامل */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  margin: 0;
  padding: 0;
  font-family: 'Inter', 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
  background-color: #fdfaf5; /* لون البيج الفاتح الرسمي */
  color: #3b3728;
  overflow-x: hidden; /* منع التمرير الأفقي المزعج */
}

/* تحسين شكل النوافذ المنبثقة (Modals) لتظهر بوضوح */
.modal-backdrop {
  background-color: rgba(62, 55, 40, 0.5) !important; /* لون داكن شفاف بلمسة بنية */
}

.modal-content {
  border: none !important;
  box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
}

/* تحسين شكل شريط التمرير (Scrollbar) ليتناسب مع التصميم البني */
::-webkit-scrollbar {
  width: 6px;
}
::-webkit-scrollbar-track {
  background: #fdfaf5;
}
::-webkit-scrollbar-thumb {
  background: #e3d1b6;
  border-radius: 10px;
}
::-webkit-scrollbar-thumb:hover {
  background: #625a41; /* يتحول للبني عند التمرير */
}

/* تنسيقات عامة للخطوط والأزرار */
h1, h2, h3, h4, h5, h6 {
  color: #625a41;
}

button {
  transition: all 0.3s ease;
}
</style>