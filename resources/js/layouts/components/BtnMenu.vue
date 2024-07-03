<script setup>
const router = useRouter()

</script>



<template>
  <RouterLink :to="{ name: 'apps-logs-list' }">
    <VImg min-width="24" src="/images/icons/user.svg" class="cursor-pointer " />
  </RouterLink>

  <VMenu transition="slide-y-transition">
    <template #activator="{ props }">
      <VBtn v-bind="props" icon variant="text" color="default" class="menu-button" size="small">
        <VImg min-width="24" src="/images/icons/beach.svg" class="cursor-pointer " />
      </VBtn>
    </template>
    <v-list>
      <v-list-item>
        <RouterLink :to="{ name: 'apps-usertypes-list' }">
          Уровни доступа
        </RouterLink>
      </v-list-item>
      <v-list-item>
        <RouterLink :to="{ name: 'apps-service-functions' }">
          Сервисные функции
        </RouterLink>
      </v-list-item>
    </v-list>
  </VMenu>


  <RouterLink :to="{ name: 'editevent', params: { event: '1' } }">
    <VImg min-width="24" src="/images/icons/calendar.svg" class="cursor-pointer " />
  </RouterLink>
</template>





<style lang="scss"></style>
