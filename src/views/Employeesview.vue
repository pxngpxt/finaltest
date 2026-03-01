<template>
    <div class="container-fluid py-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">👨‍💼 ข้อมูลพนักงาน</h4>
        <button class="btn btn-primary" @click="openAdd">
          <i class="bi bi-plus-lg"></i> Add
        </button>
      </div>
  
      <div v-if="alert.msg" :class="`alert alert-${alert.type} alert-dismissible`" role="alert">
        {{ alert.msg }}
        <button type="button" class="btn-close" @click="alert.msg=''"></button>
      </div>
  
      <div class="card shadow-sm">
        <div class="card-body p-0">
          <div v-if="loading" class="text-center py-5 text-muted">⏳ กำลังโหลดข้อมูล...</div>
          <div v-else class="table-responsive">
            <table class="table table-hover table-bordered mb-0">
              <thead class="table-dark">
                <tr>
                  <th>รหัสพนักงาน</th>
                  <th>รูปภาพ</th>
                  <th>ชื่อ</th>
                  <th>นามสกุล</th>
                  <th>ที่อยู่</th>
                  <th>เบอร์โทร</th>
                  <th class="text-center">จัดการ</th>
                </tr>
              </thead>
              <tbody>
                <tr v-if="employees.length === 0">
                  <td colspan="7" class="text-center text-muted py-4">ไม่มีข้อมูลพนักงาน</td>
                </tr>
                <tr v-for="emp in employees" :key="emp.emp_id">
                  <td>{{ emp.emp_id }}</td>
                  <td>
                    <img v-if="emp.image"
                      :src="`http://localhost/finaltest/${emp.image}`"
                      width="50" height="50"
                      style="object-fit:cover;border-radius:6px;border:1px solid #dee2e6"
                      alt="รูปพนักงาน" />
                    <span v-else class="text-muted small">ไม่มีรูป</span>
                  </td>
                  <td>{{ emp.first_name }}</td>
                  <td>{{ emp.last_name }}</td>
                  <td>{{ emp.address }}</td>
                  <td>{{ emp.phone }}</td>
                  <td class="text-center">
                    <button class="btn btn-warning btn-sm me-1" @click="openEdit(emp)">
                      <i class="bi bi-pencil"></i> Edit
                    </button>
                    <button class="btn btn-danger btn-sm" @click="confirmDelete(emp)">
                      <i class="bi bi-trash"></i> Delete
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
  
      <!-- Modal Add/Edit -->
      <div v-if="showModal" class="modal d-block" tabindex="-1" style="background:rgba(0,0,0,.5)">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header" :class="editMode ? 'bg-warning' : 'bg-primary text-white'">
              <h5 class="modal-title">
                {{ editMode ? '✏️ แก้ไขข้อมูลพนักงาน' : 'เพิ่มพนักงานใหม่' }}
              </h5>
              <button class="btn-close" @click="showModal=false"></button>
            </div>
            <div class="modal-body">
              <div class="mb-3 text-center">
                <img v-if="previewImg" :src="previewImg"
                  width="100" height="100"
                  style="object-fit:cover;border-radius:10px;border:2px solid #dee2e6;margin-bottom:8px"
                  class="d-block mx-auto" />
                <label class="form-label fw-semibold">รูปภาพ</label>
                <input type="file" class="form-control" accept="image/*" @change="onFileChange" />
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-semibold">ชื่อ <span class="text-danger">*</span></label>
                  <input v-model="form.first_name" type="text" class="form-control" placeholder="กรอกชื่อ" />
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-semibold">นามสกุล <span class="text-danger">*</span></label>
                  <input v-model="form.last_name" type="text" class="form-control" placeholder="กรอกนามสกุล" />
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">ที่อยู่</label>
                <textarea v-model="form.address" class="form-control" rows="2" placeholder="กรอกที่อยู่"></textarea>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">เบอร์โทรศัพท์</label>
                <input v-model="form.phone" type="text" class="form-control" placeholder="เช่น 0812345678" />
              </div>
            </div>
            <div class="modal-footer">
              <button class="btn btn-secondary" @click="showModal=false">Cancel</button>
              <button class="btn" :class="editMode ? 'btn-warning' : 'btn-primary'"
                @click="saveEmployee" :disabled="saving">
                <span v-if="saving" class="spinner-border spinner-border-sm me-1"></span>
                {{ editMode ? 'Update' : 'Add' }}
              </button>
            </div>
          </div>
        </div>
      </div>
  
      <!-- Modal Delete -->
      <div v-if="showDelete" class="modal d-block" tabindex="-1" style="background:rgba(0,0,0,.5)">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header bg-danger text-white">
              <h5 class="modal-title">🗑️ ยืนยันการลบ</h5>
              <button class="btn-close btn-close-white" @click="showDelete=false"></button>
            </div>
            <div class="modal-body">
              <p>คุณต้องการลบพนักงาน <strong>{{ deleteTarget?.first_name }} {{ deleteTarget?.last_name }}</strong> ใช่หรือไม่?</p>
            </div>
            <div class="modal-footer">
              <button class="btn btn-secondary" @click="showDelete=false">Cancel</button>
              <button class="btn btn-danger" @click="doDelete" :disabled="saving">
                <span v-if="saving" class="spinner-border spinner-border-sm me-1"></span>
                Yes
              </button>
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
        API:          'http://localhost/finaltest/api_php/employees.php',
        UPLOAD:       'http://localhost/finaltest/api_php/upload.php',
        IMGBASE:      'http://localhost/finaltest/',
        employees:    [],
        loading:      true,
        showModal:    false,
        showDelete:   false,
        editMode:     false,
        saving:       false,
        form:         { emp_id: '', first_name: '', last_name: '', address: '', phone: '', image: '' },
        previewImg:   '',
        fileObj:      null,
        deleteTarget: null,
        alert:        { msg: '', type: 'success' }
      }
    },
  
    mounted() { this.loadData() },
  
    methods: {
      async loadData() {
        this.loading = true
        try {
          const res = await axios.get(this.API)
          if (res.data.success) this.employees = res.data.data
        } catch { this.showAlert('โหลดข้อมูลไม่สำเร็จ', 'danger') }
        finally  { this.loading = false }
      },
  
      openAdd() {
        this.form = { emp_id: '', first_name: '', last_name: '', address: '', phone: '', image: '' }
        this.previewImg = ''; this.fileObj = null
        this.editMode = false; this.showModal = true
      },
      openEdit(emp) {
        this.form = { ...emp }
        this.previewImg = emp.image ? this.IMGBASE + emp.image : ''
        this.fileObj = null; this.editMode = true; this.showModal = true
      },
      confirmDelete(emp) { this.deleteTarget = emp; this.showDelete = true },
  
      onFileChange(e) {
        const file = e.target.files[0]
        if (!file) return
        this.fileObj    = file
        this.previewImg = URL.createObjectURL(file)
      },
  
      async saveEmployee() {
        if (!this.form.first_name || !this.form.last_name) {
          this.showAlert('กรุณากรอกชื่อและนามสกุล', 'danger'); return
        }
        this.saving = true
        try {
          if (this.fileObj) {
            const fd = new FormData()
            fd.append('image', this.fileObj)
            const up = await axios.post(this.UPLOAD, fd, { headers: { 'Content-Type': 'multipart/form-data' } })
            if (up.data.success) this.form.image = up.data.filename
          }
          const res = this.editMode
            ? await axios.put(this.API, this.form)
            : await axios.post(this.API, this.form)
          if (res.data.success) {
            this.showAlert('✅ ' + res.data.message, 'success')
            this.showModal = false; this.loadData()
          } else {
            this.showAlert(res.data.message, 'danger')
          }
        } catch { this.showAlert('เกิดข้อผิดพลาด', 'danger') }
        finally  { this.saving = false }
      },
  
      async doDelete() {
        this.saving = true
        try {
          const res = await axios.delete(this.API, { data: { emp_id: this.deleteTarget.emp_id } })
          if (res.data.success) {
            this.showAlert('✅ ' + res.data.message, 'success')
            this.showDelete = false; this.loadData()
          }
        } catch { this.showAlert('ลบไม่สำเร็จ', 'danger') }
        finally  { this.saving = false }
      },
  
      showAlert(msg, type = 'success') {
        this.alert = { msg, type }
        setTimeout(() => { this.alert.msg = '' }, 3000)
      }
    }
  }
  </script>