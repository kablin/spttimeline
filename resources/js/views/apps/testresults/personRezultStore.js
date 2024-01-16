import { defineStore } from 'pinia'
import axios from '@axios'

export const usepersonRezulStore = defineStore('personRezultStore', {
  actions: {

    async fetchData(params) {
      const x = await axios.post('/apps/rezult_array/get',  params )
       return x
    },


    async getBlade(params) {
      const x = await axios.get('/apps/rezult_array/getblade',  {params} )
       return x
    },



  },
})
