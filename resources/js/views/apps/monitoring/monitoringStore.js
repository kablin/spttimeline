import { defineStore } from 'pinia'
import axios from '@axios'

export const useMonitoringStore = defineStore('monitoringStore', {
  actions: {



    async fetchData(params) {
      const x = await axios.get('/apps/monitor/getMonitorSpt', { params })
      return x
    },

    async getMonitoringTable(params) {
      const x = await axios.get('/apps/monitor/getMonitorProfTable', { params })
      return x
    },


    async getDownTable(params) {
      const x = await axios.get('/apps/monitor/getSptMonDownTables', { params })
      return x
    },



    async fetchMsrd(params) {
      const x = await axios.get('/apps/spr_mrsd/list', { params })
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

    async fetchAdr(params) {
      const x = await axios.get('/apps/spr_adroo/list', { params })
      return x
    },


  },
})
