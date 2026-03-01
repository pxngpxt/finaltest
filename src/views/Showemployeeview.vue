<template>
    <div class="container py-4">
      <h4 class="fw-bold mb-4">👥 รายชื่อพนักงาน</h4>
  
      <div v-if="loading" class="text-center py-5 text-muted">⏳ กำลังโหลด...</div>
      <div v-else-if="employees.length === 0" class="text-center text-muted py-5">ไม่มีข้อมูลพนักงาน</div>
  
      <div v-else class="row row-cols-1 row-cols-md-3 g-4">
        <div v-for="emp in employees" :key="emp.emp_id" class="col">
          <div class="card h-100 shadow-sm text-center">
            <div class="d-flex justify-content-center align-items-center bg-light" style="height:220px;overflow:hidden">
              <img v-if="emp.image"
                :src="`http://localhost/finaltest/${emp.image}`"
                style="width:50%;height:220px;object-fit:cover"
                alt="รูปพนักงาน" />
              <div v-else style="width:150px;height:150px;border-radius:50%;background:#e2e8f0;display:flex;align-items:center;justify-content:center;font-size:48px">👤</div>
            </div>
            <div class="card-body">
              <h5 class="card-title fw-bold mb-2">{{ emp.first_name }} {{ emp.last_name }}</h5>
              <p class="text-primary small mb-1" v-if="emp.phone">
                <i class="bi bi-telephone"></i> Phone: {{ emp.phone }}
              </p>
              <p class="text-muted small mb-0" v-if="emp.address">
                <i class="bi bi-geo-alt"></i> {{ emp.address }}
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </template>
  
  <script>
  import axios from 'axios'
  
  export default {
    data() {
      return {
        employees: [],
        loading:   true
      }
    },
    mounted() { this.loadData() },
    methods: {
      async loadData() {
        this.loading = true
        try {
          const res = await axios.get('http://localhost/finaltest/api_php/employees.php')
          if (res.data.success) this.employees = res.data.data
        } catch { /* silent */ }
        finally  { this.loading = false }
      }
    }
  }
  </script>