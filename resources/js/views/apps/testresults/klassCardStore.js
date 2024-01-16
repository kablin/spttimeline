import { defineStore } from 'pinia'
import axios from '@axios'

export const useklasCardStore = defineStore('klassCardStore', {
  actions: {

    async fetchRows(params) {
      const x = await axios.get('/apps/testresults/getklassKodeslist',  {params} )
      return x
    },

    async addStudent(params) {
      const x = await axios.post('/apps/kodes/addNew',  params )
      return x
    },


    async refreshCode(params) {
      const x = await axios.post('/apps/kodes/reNewKode',  params )
      return x
    },


    async soCheck(params) {
      const x = await axios.post('/apps/kodes/check_so',  params )
      return x
    },
    

    async no13Check(params) {
      const x = await axios.post('/apps/kodes/check_no13',  params )
      return x
    },
    
    async otkCheck(params) {
      const x = await axios.post('/apps/kodes/check_otk',  params )
      return x
    },
    
    async nouseCheck(params) {
      const x = await axios.post('/apps/kodes/check_nouse',  params )
      return x
    },
    
    async noposCheck(params) {
      const x = await axios.post('/apps/kodes/check_nopos',  params )
      return x
    },
 
    async getKlassRezultP(params) {
      const x = await axios.get('/apps/klass/getKlassRezultP',  {params})
      return x
    },

    getQuestions(params) {
      const x = axios.post('/apps/test/blanklist', params)
      return x
    },

    sendRezult(params) {
      const x = axios.post('/apps/test/blankrezult', params)
      return x
    },
    

  },
})
