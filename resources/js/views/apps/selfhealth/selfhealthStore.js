import { defineStore } from 'pinia'
import axios from '@axios'

export const useSelfHealthStore = defineStore('useSelfHealthStore', {
  actions: {

    async getData(params) {
      const x = await axios.get('/apps/prof/getcheck_profile',  params )
      return x
    },
    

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


    




  },
})
