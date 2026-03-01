import { createRouter, createWebHistory } from 'vue-router'

const routes = [
  {
    path: '/',
    name: 'employees',
    component: () => import('../views/Employeesview.vue')
  },
  {
    path: '/show',
    name: 'show',
    component: () => import('../views/Showemployeeview.vue')
  }
]

const router = createRouter({
  history: createWebHistory(process.env.BASE_URL),
  routes
})

export default router