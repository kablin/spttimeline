<script setup>
import { useInstructionStore } from "@/views/apps/instructions/useInstructionStore"

const instructionStore = useInstructionStore()
const categories = ref([])
const category = ref({})
const categorycurrent = ref(-1)
const saveddialog = ref(false)

const texteditmode = ref(false)
const subcategoryeditTextmode = ref(-1)
const categoryeditTextmode = ref(-1)


const activeTab = ref('')
const activeArticle = ref()


const fetchinstruction = () => {
  instructionStore
    .fetchInstruction({
    })
    .then(response => {
      categories.value = response.data.categories
      if (response.data.categories.length) {
        category.value = response.data.categories[0]
        activeTab.value = response.data.categories[0].title
      }
      /* rows.value.forEach(function (row, i) {
         edit_mode.value.push(false)
       })*/

    })
    .catch(error => {
      console.error(error)
    })
}

fetchinstruction()


const updatetabdata = () => {

}
watch(activeTab, updatetabdata, { immediate: true })
watch(activeArticle, updatetabdata, { immediate: true })



const backTocategories = Element => {
  texteditmode.value = false
}


const textEditMode = Element => {
  texteditmode.value = true
  categoryeditTextmode.value = Element.currentTarget.getAttribute('data-category-index')
  subcategoryeditTextmode.value = Element.currentTarget.getAttribute('data-subcategory-index')
  activeArticle.value = Number(subcategoryeditTextmode.value)

}

</script>

<template>
  <section>
    <template v-if="!texteditmode">

      <VRow v-if="categories">
        <VCol cols="12" md="4">
          <VTabs v-model="activeTab" direction="vertical" grow class="v-tabs-pill">
            <VTab v-for="(item, index) in categories" :key="index" :value="item.title" class="d-block w-100">
                <span class="w-100 d-inline-block text-truncate me-auto d-flex">
                  {{ item.title }}
                </span>
            </VTab>
          </VTabs>

        </VCol>

        <VCol cols="12" md="8">
          <VWindow v-model="activeTab" class="disable-tab-transition">
            <VWindowItem v-for="(subCategory, index) in categories" :key="index" :value="subCategory.title">
              <VCard>
                <v-card-title>
                  {{ subCategory.title }}
                </v-card-title>

                <VCardText>
                  <VList class="card-list mb-6">
                    <VListItem v-for="(item, subindex) in subCategory.subcategories" :key="subindex">
                        <VListItemTitle @click="textEditMode" :data-category-index="index"
                          :data-subcategory-index="subindex" class="text-primary  d-flex align-center cursor-pointer ">
                          {{ item.title }}
                        </VListItemTitle>
                    </VListItem>
                  </VList>
                </VCardText>
              </VCard>
            </VWindowItem>
          </VWindow>
        </VCol>
      </VRow>
    </template>


    <template v-else>
      <VRow>
        <VCol cols="12" md="4">
          <VTabs v-model="activeArticle" direction="vertical" grow class="v-tabs-pill">
            <VTab v-for="(item, index) in categories[categoryeditTextmode].subcategories" :key="index" :value="index"
              class="d-block w-100">
              <span class="w-100 d-inline-block text-truncate me-auto d-flex">
                {{ item.title }}
              </span>
            </VTab>
          </VTabs>
        </VCol>

        <VCol cols="12" md="8">
          <VWindow v-model="activeArticle" class="disable-tab-transition">
            <VWindowItem v-for="(subCategory, index) in categories[categoryeditTextmode].subcategories" :key="index"
              :value="index">
              <VCard >
                <v-card-title class="d-flex">
                  {{ subCategory.title }}
                  <VBtn color="info" @click="backTocategories" class="  ms-auto">
                    Назад к разделам
                  </VBtn>
                </v-card-title>
                <VCardText v-html="subCategory.data" />
              </VCard>
            </VWindowItem>
          </VWindow>
        </VCol>
      </VRow>


    </template>


    <VDialog v-model="saveddialog" width="auto">
      <VCard>
        <VCardText> Изменения сохранены </VCardText>
        <VCardActions>
          <VBtn color="primary" block @click="saveddialog = false">
            Закрыть
          </VBtn>
        </VCardActions>
      </VCard>
    </VDialog>
  </section>
</template>

<route lang="yaml">
meta:
  navActiveLink: pages-help-center
</route>
