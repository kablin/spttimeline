import { defineStore } from 'pinia'
import axios from '@axios'

export const useWatermarkListStore = defineStore('WatermarkStore', {
  actions: {
    // 👉 Fetch users data
    async fetchWatermarks(params) {
      const x = await axios.get('/apps/watermark/list', { params })
      return x
    },

    // 👉 Add User
    addWatermark(userData) {
      return new Promise((resolve, reject) => {
        axios.post('/apps/watermarks/watermark', {
          user: userData,
        }).then(response => resolve(response))
          .catch(error => reject(error))
      })
    },

    // 👉 fetch single user
    fetchWatermark(id) {
      return new Promise((resolve, reject) => {
        axios.get(`/apps/watermark/${id}`).then(response => resolve(response)).catch(error => reject(error))
      })
    },
  },
})
