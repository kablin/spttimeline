import { defineStore } from 'pinia'
import axios from '@axios'

export const useServiceStore = defineStore('serviceStore', {
  actions: {


    async decodeRezultSave() {
      const x = await axios.get('/apps/tech/decodeRezultSave?start=1&new=1')

      return x
    },
    async updateProgress() {
      const x = await axios.get('/apps/klass/update_progress?start=1')
      
      return x
    },
    async updateOOKodess() {
      const x = await axios.get('/apps/tech/updateOOKodes?submit_kodes=1')

      return x
    },

    async updateOOpretabless() {
      const x = await axios.get('/apps/tech/updateOOpretables?submit_updates=1')

      return x
    },
    async updateMonitoringTabless() {
      const x = await axios.get('/apps/tech/updateMonitoringTable?run_it=1')

      return x
    },

    async getLogTable() {
      const x = await axios.get('/apps/nuke/index')

      return x
    },

  },
})
