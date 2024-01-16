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
  dateRangeValidator,
  courseValidator,
  klassValidator,
} from "@validators";

const props = defineProps({
  isDrawerOpen: {
    type: Boolean,
    required: true,
  },
  selectRows: 
  {
    type:Array
  },
  editData: 
  {
    type:Array
  }
});

const editShow = ref(false)
const emit = defineEmits(["update:isDrawerOpen", "userData","editKlass"]);

const isFormValid = ref(false);
const refForm = ref();
const classData = ref({});
const klasses= ref()
const klass_id = ref()
const date_begin = ref()
const date_end = ref()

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
    

       classData.value = {
        klass_id : klass_id.value  ,
        date1: date_begin,
        date2:date_end,

      }
      if (props.editData['is_edit']===true)
      {
        editShow.value=true
      }
      else   emit("userData", classData.value);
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

const editDone = (val) => {
  editShow.value=false
  emit("editKlass", classData.value);
};

const setKlasses = (val) => {
  klass_id.value = null
  klasses.value = props.selectRows.find(e => e.id === val).klasslist
};


const setKlass = (val) => {
    date_begin.value = klasses.value.find(e => e.id === val).date1
    date_end.value = klasses.value.find(e => e.id === val).date2
};


</script>

<template>
    <v-dialog v-model="editShow" width="auto">
      <v-card width="400px" class="px-4">
        <v-card-title>Изменить</v-card-title>
        <v-card-text>
          ...
        </v-card-text>
        <v-card-actions>
          <v-btn color="primary" variant="flat" class="mx-auto" @click="editShow = false">Закрыть</v-btn>
          <v-btn color="error" variant="flat" class="mx-auto" @click="editDone">Сохранить</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>




  <VNavigationDrawer temporary :width="450" location="end" class="scrollable-content" :model-value="props.isDrawerOpen"
    @update:model-value="handleDrawerModelValueUpdate">
    <!-- 👉 Title -->
    <div class="d-flex align-center pa-6 pb-1">
      <h6 class="text-h6">Планирование ПМО для пользователя:</h6>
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
              <VCol cols="12">
              <VSelect  class="" item-title="name" item-text="name" item-value="id" label="Адрес расположения класса/группы"
                :items="props.selectRows"   @update:modelValue="setKlasses"
                variant="outlined"></VSelect>
              </VCol>

              <VCol cols="12">
              <VSelect  class="" item-title="num" item-text="num" item-value="id" label="Класс/группа"
                :items="klasses" v-model="klass_id"  variant="outlined" :rules="[requiredValidator]"   @update:modelValue="setKlass">  </VSelect>
              </VCol>


              <VCol cols="12">
                <VTextField v-model="date_begin" :rules="[requiredValidator]" type="date"
                  label="Дата начала тестирования" />
              </VCol>


              <VCol cols="12">
                <VTextField v-model="date_end" :rules="[requiredValidator,dateRangeValidator(date_end, date_begin)]" type="date"
                  label="Дата окончания тестирования" />
              </VCol>

     
              <!-- 👉 Submit and Cancel -->
              <VCol cols="12">
                <VBtn type="submit" class="me-3"> Запланировать </VBtn>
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
.liter input{
  text-transform: uppercase
}

</style>
