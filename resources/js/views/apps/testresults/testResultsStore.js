import { defineStore } from 'pinia'
import axios from '@axios'

export const usetestResultsStore = defineStore('TestResultsStore', {
  actions: {

    async fullReport(params) {
      const x = await axios.get('/apps/monitor/getSptReportItog',  {params} )
      return x
    },


    async deleteKlass(params) {
      const x = await axios.post('/apps/klass/delete',  params )
      return x
    },

    async fetchUKlasses(params) {
      const x = await axios.post('/apps/testresults/getklasslist',  params )
      return x
    },

    async getOouser(params) {
      const x = await axios.post('/apps/oo_info/oouser', params)
      return x
    },

    async getOoadr(params) {
      const x = await axios.post('/apps/oo_info/ooadr', params)
      return x
    },

    async showOOdata(params) {
      const x = await axios.post('/apps/oo_info/oo', params)
      return x
    },

    async getOOlist(params) {
      const x = await axios.get('/apps/spr_oo/list', params)
      return x
    },

    async getOkruglist(params) {
      const x = await axios.get('/apps/spr_okrug/list', params)
      return x
    },

    async getTestlist(params) {
      const x = await axios.get('/apps/spr_type/list', params)
      return x
    },

    async fetchResults(params) {
      const x = await axios.get('/apps/klass/getKlassRezult',  {params} )
      return x
    },

    async editKlass(params) {
      const x = await axios.post('/apps/klass/update', params)
      return x
    },


    async getKlassResultTable(params) {
      const x = await axios.get('/apps/testresults/getKlassKodesListRes', {params})
      return x
    },

    async refreshKlassData(params) {
      const x = await axios.get('/apps/klass/update_progressi', {params})
      return x
    },


    addKlass(params) {
      return new Promise((resolve, reject) => {
        axios.post('/apps/testresults/addklass', params).then(response => resolve(response))
          .catch(error => reject(error))
      })
    },


  },
})
