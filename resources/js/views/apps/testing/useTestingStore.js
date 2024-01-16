import { defineStore } from 'pinia'
import axios from '@axios'


export const useTestingStore = defineStore('TestingStore', {
  actions: {
    // 👉 Fetch usertypes data
    async testCode(params) {
      const x = await axios.post('/apps/kodes/check', params)
      return x
    },


    getQuestions(params) {
      const x = axios.post('/apps/test/list', params)
      return x
    },

    sendProfile(params) {
      const x = axios.post('/apps/test/config', params)
      return x
    },

    sendRezult(params) {
      const x = axios.post('/apps/test/rezult', params)
      return x
    },


    sendError(params) {
      const x = axios.post('/apps/test/error', params)
      return x
    },



  },
})
