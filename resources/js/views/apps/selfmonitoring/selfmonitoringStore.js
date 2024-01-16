import { defineStore } from 'pinia'
import axios from '@axios'

export const useSelfMonitoringStore = defineStore('selfMonitoringStore', {
  actions: {

        
    async fetchData(params) {
       const x = await axios.get('/apps/monitor/getMonitorSpt', { params })
       return x
     },
     

  },
})
