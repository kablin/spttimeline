import { defineStore } from 'pinia'
import axios from '@axios'

export const usePmoStore = defineStore('usePmoStore', {
  actions: {

    async fetchСlasses(params) {
      const x = await axios.get('/apps/pmo/getPMOKlassList',  {params} )
      return x
    },

    async fetchAddr(params) {
      const x = await axios.get('/apps/oo_info/ooadr_klasses',  params )
      return x
    },

    async addKlass(params) {
      const x = await axios.post('/apps/klass/UpdateKlassPMO',  params )
      return x
    },


    async getKlass(params) {
      const x = await axios.get('/apps/pmo/getPMOKlassKodesList', { params} )
      return x
    },


    async getListDenied(params) {
      const x = await axios.get('/apps/spr_pmootkaz/list', { params} )
      return x
    },


    sendCheck(params) {
      const x = axios.post('/apps/kodes/check_pmo', params)
      return x
    },


    sendDenied(params) {
      const x = axios.post('/apps/kodes/check_pmo_otkaz', params)
      return x
    },

    async fetchMonitoring(params) {
      const x = await axios.get('/apps/monitor/getMonitorPmo', { params })
      return x
    },

    async getReport(params) {
      const x = await axios.get('/apps/monitor/getPMOReportAItog', { params })
      return x
    },


    
/*
    async saveData(params) {
      const x = await axios.post('/apps/prof/checkstore',  params )
      return x
    },



    async getGuide(url) {
      const x = await axios.get(url)
      return x
    },
  


    async getInfo(params) {
      const x = await axios.get('/apps/prof/getProfCheckListToFill',  params )
      return x
    },

*/
    




  },
})
