<script setup>
import { useInstructionStore } from "@/views/apps/instructions/useInstructionStore"

const instructionStore = useInstructionStore()
const categories = ref([])
const category = ref({})
const categoryedit = ref(-1)
const subcategoryedit = ref(-1)
const categorycurrent = ref(-1)
const saveddialog = ref(false)

const texteditmode = ref(false)
const subcategoryeditTextmode = ref(-1)
const categoryeditTextmode = ref(-1)


const activeTab = ref('')
const activeArticle = ref()

const showredactor = ref(false)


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




const editClick = Button => {
  categoryedit.value = Button.currentTarget.getAttribute('data-category-index')
}

const editsubClick = Button => {
  categorycurrent.value = Button.currentTarget.getAttribute('data-category-index')
  subcategoryedit.value = Button.currentTarget.getAttribute('data-subcategory-index')
}

const endeditClick = Button => {
  categoryedit.value = -1
}


const addCatClick = Button => {
  const cat = {}
  cat.title = "Новый раздел"
  cat.subcategories = []
  categories.value.push(cat)
  categoryedit.value = categories.value.length - 1

}

const addsubCatClick = Button => {
  const subcat = {}
  subcat.title = "Новый подраздел"
  categories.value[Button.currentTarget.getAttribute('data-category-index')].subcategories.push(subcat)
  categorycurrent.value = Button.currentTarget.getAttribute('data-category-index')
  subcategoryedit.value = categories.value[Button.currentTarget.getAttribute('data-category-index')].subcategories.length - 1
}


const textEditMode = Element => {
  texteditmode.value = true
  categoryeditTextmode.value = Element.currentTarget.getAttribute('data-category-index')
  subcategoryeditTextmode.value = Element.currentTarget.getAttribute('data-subcategory-index')
  activeArticle.value = Number(subcategoryeditTextmode.value)

}


const backTocategories = Element => {
  texteditmode.value = false
}


const saveInstruction = () => {
  instructionStore
    .saveInstruction(categories.value)
    .then(response => {
      saveddialog.value = true
      subcategoryedit.value = -1
      categoryedit.value = -1
    })
    .catch(error => {
      console.error(error)
    })
}




</script>

<template>
  <section>
    <template v-if="!texteditmode">

      <VRow v-if="categories">
        <VCol cols="12" md="4">
          <VTabs v-model="activeTab" direction="vertical" grow class="v-tabs-pill">
            <VTab v-for="(item, index) in categories" :key="index" :value="item.title" class="d-block w-100">
              <template v-if="index !== Number(categoryedit)">
                <VBtn class="ms-0 me-2" :data-category-index="index" variant="outlined" density="compact" color="error"
                  @click="categories.splice(index, 1)" icon="ph:trash">
                </VBtn>

                <VBtn class="ms-0 me-2" :data-category-index="index" variant="outlined" density="compact" color="success"
                  @click="editClick" icon="clarity:edit-line">
                </VBtn>
                <span class="w-100 d-inline-block text-truncate me-auto d-flex">
                  {{ item.title }}
                </span>
              </template>
              <template v-else>
                <VBtn class="ms-0 me-2" :data-category-index="index" variant="outlined" density="compact" color="success"
                  @click="endeditClick" icon="octicon:check-24">
                </VBtn>

                <VTextField fixed="true" class="px-0 " v-model="categories[index].title" required />
              </template>
            </VTab>
          </VTabs>

          <VBtn class="d-flex mt-5 ms-auto" @click="addCatClick" variant="outlined" density="compact" color="success">
            Добавить раздел
          </VBtn>

        </VCol>

        <VCol cols="12" md="8">
          <VWindow v-model="activeTab" class="disable-tab-transition">
            <VWindowItem v-for="(subCategory, index) in categories" :key="index" :value="subCategory.title">
              <VCard>
                <v-card-title>
                  <VBtn class="ms-0 me-2" @click="addsubCatClick" :data-category-index="index" variant="outlined"
                    density="compact" color="success" icon="charm:plus">
                  </VBtn>
                  {{ subCategory.title }}
                </v-card-title>

                <VCardText>
                  <VList class="card-list mb-6">
                    <VListItem v-for="(item, subindex) in subCategory.subcategories" :key="subindex">
                      <div
                        v-if="(Number(subindex) !== Number(subcategoryedit)) || (Number(index) !== Number(categorycurrent))"
                        class="d-flex">
                        <VBtn class="ms-0 me-2" :data-category-index="index" :data-subcategory-index="subindex"
                          variant="outlined" density="compact" color="success" @click="editsubClick"
                          icon="clarity:edit-line">
                        </VBtn>

                        <VListItemTitle @click="textEditMode" :data-category-index="index"
                          :data-subcategory-index="subindex" class="text-primary  d-flex align-center cursor-pointer ">
                          {{ item.title }}
                        </VListItemTitle>

                        <VBtn class="ms-0 me-2 ms-auto" :data-category-index="index" variant="outlined" density="compact"
                          color="error" @click="categories[index].subcategories.splice(subindex, 1)" icon="ph:trash">
                        </VBtn>
                      </div>

                      <div v-else class="d-flex">
                        <VBtn class="ms-0 me-2" :data-category-index="index" variant="outlined" density="compact"
                          color="success" @click="subcategoryedit = -1" icon="octicon:check-24">
                        </VBtn>

                        <VTextField fixed="true" class="px-0 " v-model="categories[index].subcategories[subindex].title"
                          required />
                      </div>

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
              <VCard v-if="!showredactor" class="overflow-visible">
                <v-card-title class="d-flex overflow-visible" style="white-space: inherit;">
                  <VBtn class="ms-0 me-2" :data-category-index="index" variant="outlined" density="compact"
                    color="success" @click="showredactor = true" icon="clarity:edit-line">
                  </VBtn>
                  {{ subCategory.title }}
                  <VBtn color="info" @click="backTocategories" class="  ms-auto">
                    Назад к разделам
                  </VBtn>
                </v-card-title>
                <VCardText v-html="subCategory.data" />
              </VCard>
              <VCard v-else>
                <v-card-title class="d-flex"  style="white-space: inherit;">
                  <VBtn class="ms-0 me-2" :data-category-index="index" variant="outlined" density="compact"
                    color="success" @click="showredactor = false" icon="octicon:check-24">
                  </VBtn>
                  {{ subCategory.title }}
                  <VBtn color="info" @click="backTocategories" class="  ms-auto">
                    Назад к разделам
                  </VBtn>
                </v-card-title>
                <QuillEditor v-model:content="subCategory.data" theme="snow" content-type="html" toolbar="full"
                  height="500" style="min-height:400px" />
              </VCard>
            </VWindowItem>
          </VWindow>
        </VCol>
      </VRow>


    </template>


    <VBtn class="ms-auto d-flex mt-16" @click="saveInstruction" variant="flat" color="success">
      Сохранить
    </VBtn>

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
