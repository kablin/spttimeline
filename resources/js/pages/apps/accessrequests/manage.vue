<script setup>
import { PerfectScrollbar } from "vue3-perfect-scrollbar";
import axios from '@axios'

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
  selectRows:
  {
    type: Array
  },
  editData:
  {
    type: Array
  }
});


const emit = defineEmits(["update:isDrawerOpen", "userData", "editKlass"]);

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



const btbExex = (url) => {
  axios.post(url, {
    spt_access_id:  props.editData['spt_access_id']
  }).then(response => {
    emit("update:isDrawerOpen", false);
    emit("userData", []);
    }).catch(e => {
    const { errors: formErrors } = e
    console.error(e)
  })
}



const onSubmit = () => {
/*  refForm.value?.validate().then(({ valid }) => {
    if (valid) {

      var t_type = 0
      if (props.editData['std_type'] === '2') t_type = 3
      else if (props.editData['spt_klass_num'] <= 9) t_type = 1
      else t_type = 2

      const classData = {
        spt_klass_num: props.editData['spt_klass_num'],
        spt_klass_liter: props.editData['spt_klass_liter'].length == 1 ? props.editData['spt_klass_liter'].toUpperCase() : props.editData['spt_klass_liter'],
        spt_klass_comment: props.editData['spt_klass_comment'],
        spt_klass_kolvo: props.editData['spt_klass_kolvo'],
        spt_klass_rez_type: t_type,
        spt_klass_date: props.editData['spt_klass_date'],
        spt_klass_oo_bd_id_adr: props.editData['spt_klass_oo_bd_id_adr'],
      }
      if (props.editData['is_edit'] === true)
        emit("editKlass", classData);
      else emit("userData", classData);
      emit("update:isDrawerOpen", false);
      nextTick(() => {
        refForm.value?.reset();
        refForm.value?.resetValidation();
      });
    }
  });*/
};

const handleDrawerModelValueUpdate = (val) => {
  emit("update:isDrawerOpen", val);

};
</script>

<template>
  <VNavigationDrawer temporary :width="450" location="end" class="scrollable-content" :model-value="props.isDrawerOpen"
    @update:model-value="handleDrawerModelValueUpdate">
    <!-- 👉 Title -->
    <div class="d-flex align-center pa-6 pb-1">
      <h6 class="text-h6">Обработка заявки</h6>

      <VSpacer />

      <!-- 👉 Close btn -->
      <VBtn variant="tonal" color="default" icon size="32" class="rounded" @click="closeNavigationDrawer">
        <VIcon size="18" icon="tabler-x" />
      </VBtn>
    </div>

    <PerfectScrollbar :options="{ wheelPropagation: false }">
      <VCard flat>
        <VCardText>
          <!-- 👉 Form -->
          <VForm ref="refForm" v-model="isFormValid" @submit.prevent="onSubmit">

            <VRow>

              <VCol cols="12" v-html="props.selectRows['alarm']">

              </VCol>
              <VCol cols="12" v-html="props.selectRows['body']">

              </VCol>

            </VRow>
          </VForm>
        </VCardText>
        <VCardActions>
          <VBtn class="" v-for="(btn,index) in props.selectRows['buttons']" variant="flat"  @click="btbExex(btn['route'])"> {{ btn['txt'] }} </VBtn>
          <VBtn type="reset" variant="tonal" color="secondary" @click="closeNavigationDrawer">
            Закрыть
          </VBtn>
        </VCardActions>

      </VCard>
    </PerfectScrollbar>
  </VNavigationDrawer>
</template>

<style lang="scss">
.liter input {
  text-transform: uppercase
}
</style>