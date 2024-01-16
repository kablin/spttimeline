import { defineStore } from 'pinia'
import axios from '@axios'

export const useWasteStore = defineStore('WasteStore', {
  actions: {

    async fetchData(params) {
      const x = await axios.get('/apps/watermark/oolist',  {params} )
      return x
    },

    async saveplanDate(params) {
      const x = await axios.post('/apps/watermark/SetF4date',  {params} )
      return x
    },


    async saveLink(params) {
      const x = await axios.post('/apps/watermark/SetF6Link',  {params} )
      return x
    },

    async getWatersAdr(params) {
      const x = await axios.get('/apps/watermark/getWatersAdr',  {params} )
      return x
    },

    async getWatersAdmin(params) {
      const x = await axios.get('/apps/watermark/getWatersAdmin',  {params} )
      return x
    },

    
    async recomendationGet(params) {
      const x = await axios.post('/apps/watermark/checkOORek_box',  {params} )
      return x
    },


    async linkAprove(params) {
      const x = await axios.post('/apps/watermark/checkOOConfirm_box',  {params} )
      return x
    },

    async fetchStatus(params) {
      const x = await axios.get('/apps/spr_watstatus/list',  {params} )
      return x
    },
    
  },
})
