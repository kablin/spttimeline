<script setup>

const router = useRouter()


function goLogin(data) {
  router.push({ path: '/login' })
}
</script>




<template>
  <v-app-bar class="top-menu d-flex">
    <VImg max-width="44" src="/images/logosmall.svg" class="ms-5 " />

    <VBtn v-if="router.currentRoute.value.name === 'home' || router.currentRoute.value.name === 'profile'" variant="flat"
      class="ms-auto me-3 text-capitalize" color="success" @click="goLogin"> Авторизация </VBtn>
  </v-app-bar>
</template>

<route lang="yaml">
meta:
  action: read
  subject: Testing
</route>



<style lang="scss">
.top-menu {
  background: rgba(255, 255, 255, 0.5) !important;

}
</style>
