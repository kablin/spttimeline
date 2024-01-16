import { defineStore } from 'pinia'
import axios from '@axios'

export const usesptCheckListStore = defineStore('sptCheckListStore', {
  actions: {

    async getList(params) {
      const x = await axios.get('/apps/spt/getSptCheckList', { params })
      return x
    },

    async storeList(params) {
      const x = await axios.post('/apps/prof/storeSptCheckList',  params )
      return x
    },



  },
})
