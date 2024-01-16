<script setup>
import { VForm } from 'vuetify/components'
import authV2RegisterIllustrationBorderedDark from '@images/pages/auth-v2-register-illustration-bordered-dark.png'
import authV2RegisterIllustrationBorderedLight from '@images/pages/auth-v2-register-illustration-bordered-light.png'
import authV2RegisterIllustrationDark from '@images/pages/auth-v2-register-illustration-dark.png'
import authV2RegisterIllustrationLight from '@images/pages/auth-v2-register-illustration-light.png'
import authV2MaskDark from '@images/pages/misc-mask-dark.png'
import authV2MaskLight from '@images/pages/misc-mask-light.png'
import { useAppAbility } from '@/plugins/casl/useAppAbility'
import AuthProvider from '@/views/pages/authentication/AuthProvider.vue'
import axios from '@axios'
import { useGenerateImageVariant } from '@core/composable/useGenerateImageVariant'
import { VNodeRenderer } from '@layouts/components/VNodeRenderer'
import { themeConfig } from '@themeConfig'
import {
  alphaDashValidator,
  emailValidator,
  requiredValidator,
  russianValidator,
  integerValidator
} from '@validators'

const refVForm = ref()
const username = ref('')
const position = ref('')
const email = ref('')
const password = ref('')
const organisation_number = ref('')
const phone = ref('')
const privacyPolicies = ref(true)
const loading = ref(false)
const search = ref()
const messageShow = ref(false);
const infoMessage = ref("");

// Router
const route = useRoute()
const router = useRouter()

// Ability
const ability = useAppAbility()

const OO = ref([])
const OO_ = ref([])
const Dol = ref([])

// Form Errors
const errors = ref({
  email: undefined,
  password: undefined,
})

const register = () => {
  axios.post('/apps/access/addRequest', {


    oo_id: organisation_number.value,
    phone: phone.value,
    email: email.value.toLowerCase(),
    name: username.value,
    post: position.value,
    spt_access_agreement: privacyPolicies.value ? 1 :0,

  }).then(r => {
    /* const { accessToken, userData, userAbilities } = r.data
 
     localStorage.setItem('userAbilities', JSON.stringify(userAbilities))
     ability.update(userAbilities)
     localStorage.setItem('userData', JSON.stringify(userData))
     localStorage.setItem('accessToken', JSON.stringify(accessToken))*/

    infoMessage.value = r.data.status
    phone.value = ''
    email.value = ''
    username.value = ''
    position.value = ''
    privacyPolicies.value = false
    organisation_number.value = ''

    messageShow.value = true

    refVForm.value.reset()

    // Redirect to `to` query if exist or redirect to index route
    //router.replace(route.query.to ? String(route.query.to) : '/')

    return null
  }).catch(e => {
    console.error(e)
    const { errors: formErrors } = e.data

    errors.value = formErrors
    console.error(e.response.data)
  })
}





const filterOO = () => {
  if (search.value) {
    loading.value = true
    setTimeout(() => {
      if (search.value.length > 2) {
        OO_.value = []
        var sub = OO.value.filter(v => v.name.toLowerCase().indexOf(search.value.toLowerCase()) >= 0)
        if (sub.length < 30)
          OO_.value = sub
      }
      else OO_.value = []

      loading.value = false
    }, 500)
  }

};



const getOOlist = () => {
  axios.get('/apps/spr_oo/list', {

  }).then(response => {
    OO.value = response.data;
  }).catch(e => {
    const { errors: formErrors } = e.response.data
    console.error(e.response.data)
  })
}


const getPostlist = () => {
  axios.get('/apps/spr_post/list', {

  }).then(response => {
    Dol.value = response.data;
  }).catch(e => {
    const { errors: formErrors } = e.response.data
    console.error(e.response.data)
  })
}


getPostlist()

getOOlist()

const imageVariant = useGenerateImageVariant(authV2RegisterIllustrationLight, authV2RegisterIllustrationDark, authV2RegisterIllustrationBorderedLight, authV2RegisterIllustrationBorderedDark, true)
const authThemeMask = useGenerateImageVariant(authV2MaskLight, authV2MaskDark)
const isPasswordVisible = ref(false)

const onSubmit = () => {
  refVForm.value?.validate().then(({ valid: isValid }) => {
    if (isValid)
      register()
  })
}
</script>

<template>
  <v-dialog v-model="messageShow" width="auto">
    <DialogCloseBtn @click="messageShow = !messageShow" />
    <v-card class="px-4">
      <v-card-title>
        {{ titleMessage }}
      </v-card-title>
      <v-card-text v-html="infoMessage"> </v-card-text>
      <v-card-actions>
        <v-btn color="primary" class="me-auto" @click="messageShow = false">Закрыть</v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>



  <VRow no-gutters class="auth-wrapper ">
    <VCol lg="5" class="d-none d-lg-flex">
      <div class="position-relative auth-bg  rounded-lg w-100 ma-8 me-0 ">
        <div class="d-flex align-center justify-center w-100 h-100">
          <VImg max-width="371" src="/images/logo-register.png" class="auth-illustration mt-16 mb-2" />
        </div>
      </div>
    </VCol>

    <VCol cols="12" lg="7" class="d-flex align-center justify-center">
      <VCard flat :max-width="700" class="mt-12 mt-sm-0 pa-4">
        <VCardText>

          <div class="d-flex align-center  w-100 h-100">
            <RouterLink class="text-primary ms-2 mb-1" :to="{ name: 'home' }">
              <VImg max-width="182" min-width="182" min-height="182" src="/images/logo-m.svg"
                class="auth-illustration  mb-2" />
            </RouterLink>
          </div>

          <h5 class="text-h5 font-weight-semibold mb-1">
            Оставить заявку
          </h5>
          <p class="mb-0">
            Заполните заявку на доступ к личному кабинету
          </p>
        </VCardText>

        <VCardText>
          <VForm ref="refVForm" @submit.prevent="onSubmit">
            <VRow>
              <!-- Username -->
              <VCol cols="6">
                <VTextField v-model="username" :rules="[requiredValidator, russianValidator]" label="ФИО" />
              </VCol>

              <VCol cols="6">

                <VSelect class="" item-title="name" item-value="id" label="Должность" :items="Dol"
                  v-model="position" variant="outlined"></VSelect>

                <!--VTextField v-model="position" :rules="[requiredValidator, russianValidator]" label="Должность" /-->
              </VCol>


              <VCol cols="6">
                <!--VTextField v-model="organisation_number" :rules="[requiredValidator, integerValidator]"
                  label="№ образовательной организации" /-->



                <v-autocomplete item-title="name" item-value="id" :rules="[requiredValidator]"
                  label="№ образовательной организации" :items="OO_" :model-value="organisation_number" v-model="organisation_number" hide-no-data
                  clearable placeholder="Начните вводить название" :loading="loading" hide-details variant="outlined"
                  v-model:search="search" @update:search="filterOO">
                </v-autocomplete>


              </VCol>

              <VCol cols="6">
                <VTextField pattern="[1-4]{5}" v-model="phone" :rules="[requiredValidator]" label="Телефон" />
              </VCol>

              <!-- email -->
              <VCol cols="12">
                <VTextField v-model="email" :rules="[requiredValidator, emailValidator]" label="Адрес электронной почты"
                  type="email" />
              </VCol>

              <!-- password -->
              <!--VCol cols="6">
                <VTextField
                  v-model="password"
                  :rules="[requiredValidator]"
                  label="Password"
                  :type="isPasswordVisible ? 'text' : 'password'"
                  :append-inner-icon="isPasswordVisible ? 'tabler-eye-off' : 'tabler-eye'"
                  @click:append-inner="isPasswordVisible = !isPasswordVisible"
                />
              </VCol-->
              <VCol cols="12">
                <div class="d-flex align-center mt-2 mb-4">
                  <VCheckbox id="privacy-policy" v-model="privacyPolicies" inline />
                  <VLabel for="privacy-policy" class="pb-1" style="opacity: 1;">
                    <span class="me-1">Даю согласие на обработку моих персональных данных</span>

                  </VLabel>
                </div>

                <VBtn block type="submit">
                  Отправить заявку
                </VBtn>
              </VCol>

              <!-- create account -->
              <VCol cols="12" class="text-center text-base">
                <span>У вас есть аккаунт? </span>
                <RouterLink class="text-primary ms-2" :to="{ name: 'login' }">
                  Войти
                </RouterLink>
              </VCol>

            </VRow>
          </VForm>
        </VCardText>
      </VCard>
    </VCol>
    <v-footer class="d-flex align-end">
      &copy; &nbsp; || 2019-
      {{ new Date().getFullYear() }}

    </v-footer>

  </VRow>
</template>

<style lang="scss">
@use "@core-scss/template/pages/page-auth.scss";
</style>


<route lang="yaml">
meta:
  layout: blank
  action: read
  subject: Auth
  redirectIfLoggedIn: true
</route>
