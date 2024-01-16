import { defineStore } from 'pinia'
import axios from '@axios'

export const useProfilactMonitoringStore = defineStore('profilactMonitoringStore', {
  actions: {

    async fetchData(params) {
      const x = await axios.get('/apps/monitor/getProfMonitor', { params })
      return x
    },

 
/*
    async fetchNapr(params) {
      const x = await axios.get('/apps/spr_mrsd/list', { params })
      return x
    },
*/
    async fetchWeek(params) {
      const x = await axios.get('/apps/navigator/weekslist', { params })
      return x
    },

    async fetchOkrug(params) {
      const x = await axios.get('/apps/spr_okrug/list', { params })
      return x
    },

    async fetchOO(params) {
      const x = await axios.get('/apps/spr_oo/list', { params })
      return x
    },

    async fetchEventType(params) {
      const x = await axios.get('/apps/spr_pactype/list', { params })
      return x
    },



  },
})
