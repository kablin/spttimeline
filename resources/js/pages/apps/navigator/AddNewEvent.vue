<script setup>
import { PerfectScrollbar } from "vue3-perfect-scrollbar";
//import { VDatePicker } from "vuetify/labs/VDatePicker";

import {
  alphaDashValidator,
  emailValidator,
  requiredValidator,
  russianValidator,
  russianoneValidator,
  integerValidator,
} from "@validators";

const props = defineProps({
  isDrawerOpen: {
    type: Boolean,
    required: true,
  },
  selectRows: {
    type: Array
  },
  editData: {
    type: Array
  },
});


const emit = defineEmits(["update:isDrawerOpen", "saveEvent", "editEvent"]);

const isFormValid = ref(false);
const refForm = ref();

// 👉 drawer close
const closeNavigationDrawer = () => {
  emit("update:isDrawerOpen", false);
  nextTick(() => {
    refForm.value?.reset();
    refForm.value?.resetValidation();
  });
};




const onSubmit = () => {
  refForm.value?.validate().then(({ valid }) => {
    if (valid) {



      const classData = {
        spt_actions_date1: props.editData['spt_actions_date1'],
        spt_actions_type_id: props.editData['spt_actions_type_id'],
        spt_actions_id: props.editData['spt_actions_id'],

        spt_actions_name_full: props.editData['spt_actions_name_full'],
        spt_actions_link_1: props.editData['spt_actions_link_1'],
        spt_actions_link_2: props.editData['spt_actions_link_2'],
        spt_actions_link_3: props.editData['spt_actions_link_3'],

        spt_actions_k1: props.editData['spt_actions_k'][1] ? props.editData['spt_actions_k'][1]:0 ,
        spt_actions_k2: props.editData['spt_actions_k'][2] ? props.editData['spt_actions_k'][2]:0 ,
        spt_actions_k3: props.editData['spt_actions_k'][3] ? props.editData['spt_actions_k'][3]:0 ,
        spt_actions_k4: props.editData['spt_actions_k'][4] ? props.editData['spt_actions_k'][4]:0 ,
        spt_actions_k5: props.editData['spt_actions_k'][5] ? props.editData['spt_actions_k'][5]:0 ,
        spt_actions_k6: props.editData['spt_actions_k'][6] ? props.editData['spt_actions_k'][6]:0 ,
        spt_actions_k7: props.editData['spt_actions_k'][7] ? props.editData['spt_actions_k'][7]:0 ,
        spt_actions_k8: props.editData['spt_actions_k'][8] ? props.editData['spt_actions_k'][8]:0 ,
        spt_actions_k9: props.editData['spt_actions_k'][9] ? props.editData['spt_actions_k'][9]:0 ,
        spt_actions_k10: props.editData['spt_actions_k'][10] ? props.editData['spt_actions_k'][10]:0 ,
        spt_actions_k11: props.editData['spt_actions_k'][11] ? props.editData['spt_actions_k'][11]:0 ,        
        spt_actions_k12: props.editData['spt_actions_k'][12] ? props.editData['spt_actions_k'][12]:0 ,        
        spt_actions_c1: props.editData['spt_actions_c'][1] ? props.editData['spt_actions_c'][1]:0 ,
        spt_actions_c2: props.editData['spt_actions_c'][2] ? props.editData['spt_actions_c'][2]:0 ,
        spt_actions_c3: props.editData['spt_actions_c'][3] ? props.editData['spt_actions_c'][3]:0 ,
        spt_actions_c4: props.editData['spt_actions_c'][4] ? props.editData['spt_actions_c'][4]:0 ,
        spt_actions_c5: props.editData['spt_actions_c'][5] ? props.editData['spt_actions_c'][5]:0 ,

        
      }
      if (props.editData['is_edit'] === true)
        emit("editEvent", classData);
      else emit("saveEvent", classData);
      emit("update:isDrawerOpen", false);
      nextTick(() => {
        refForm.value?.reset();
        refForm.value?.resetValidation();
      });
    }
  });
};

const handleDrawerModelValueUpdate = (val) => {
  emit("update:isDrawerOpen", val);

};
</script>

<template>
  <VNavigationDrawer temporary location="end" class="scrollable-content w-50" :model-value="props.isDrawerOpen"
    @update:model-value="handleDrawerModelValueUpdate">
    <!-- 👉 Title -->
    <div class="d-flex align-center pa-6 pb-1">
      <h6 class="text-h6">Добавить мероприятие</h6>

      <VSpacer />

      <!-- 👉 Close btn -->
      <VBtn variant="tonal" color="default" icon size="32" class="rounded" @click="closeNavigationDrawer">
        <VIcon size="18" icon="tabler-x" />
      </VBtn>
    </div>

    <PerfectScrollbar :options="{ wheelPropagation: false }">
      <VCard flat class="klass-table">
        <VCardText>
 
          <VForm ref="refForm" v-model="isFormValid" @submit.prevent="onSubmit">
            <VRow>

              <VCol cols="12">
                <VTextField v-model="props.editData['spt_actions_date1']" :rules="[requiredValidator]" type="date"
                  label="Дата мероприятия" />
              </VCol>
              <VCol cols="12">

                <VSelect class="" item-title="name" item-value="id" label="Вид мероприятия" :items="props.selectRows"
                  v-model="props.editData['spt_actions_type_id']" variant="outlined"></VSelect>
              </VCol>

              <VCol cols="12">
                <VTextField v-model="props.editData['spt_actions_name_full']" :rules="[requiredValidator]"
                  label="Название" />
              </VCol>

              <VCol cols="12">
                <VTextField v-model="props.editData['spt_actions_link_1']" label="Ссылка на сайт" />
              </VCol>

              <VCol cols="12">
                <VTextField v-model="props.editData['spt_actions_link_2']" label="Ссылка на сайт" />
              </VCol>


              <VCol cols="12">
                <VTextField v-model="props.editData['spt_actions_link_3']" label="Ссылка на сайт" />
              </VCol>

              Внесите данные по обучающимся в параллели классов принявших участие в мероприятии


              <VCol cols="12">
                <VTable>
                  <tbody>
                    <tr style="height: 3.75rem;">
                      <td class="pa-0 text-center">КЛАСС
                      </td>
                      <td v-for="index in 12" class="text-center">{{ index }}
                      </td>
                    </tr>
                    <tr>
                      <td>КОЛ
                      </td>
                      <td v-for="index in 12" class="pa-0">
                        <VTextField v-model="props.editData['spt_actions_k'][index]" :rules="[integerValidator]" />
                      </td>
                    </tr>
                  </tbody>
                </VTable>

                <VTable class="mt-10">
                  <tbody class="pa-0">
                    <tr style="height: 3.75rem;">
                      <td>КУРС
                      </td>
                      <td v-for="index in 5" class="text-center">{{ index }}
                      </td>
                    </tr>
                    <tr>
                      <td>КОЛ
                      </td>
                      <td v-for="index in 5" class="pa-1">
                        <VTextField v-model="props.editData['spt_actions_c'][index]" :rules="[integerValidator]" />
                      </td>
                    </tr>
                  </tbody>
                </VTable>
              </VCol>


              <VCol cols="12">
                <VBtn type="submit" class="me-3"> Добавить </VBtn>
                <VBtn type="reset" variant="tonal" color="secondary" @click="closeNavigationDrawer">
                  Закрыть
                </VBtn>
              </VCol>
            </VRow>
          </VForm>
        </VCardText>
      </VCard>
    </PerfectScrollbar>
  </VNavigationDrawer>
</template>

<style lang="scss">
.liter input {
  text-transform: uppercase
}

.klass-table {
  table {
    border: 1px solid #e6e6e6;
  }

  table th {
    border-top: 1px solid #e6e6e6;
  }

  table th+th {
    border-left: 1px solid #e6e6e6;
  }

  table td+td {
    border-left: 1px solid #e6e6e6;
  }

  table td[rowspan]:last-child {
    border-right: 1px solid #e6e6e6;
  }
}
</style>