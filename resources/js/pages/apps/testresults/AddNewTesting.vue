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
      var t_type=0
      if (props.editData['std_type']=== '2') t_type=3
      else if (props.editData['spt_klass_num']  <=9) t_type=1
      else t_type=2

       classData.value = {
        spt_klass_num: props.editData['spt_klass_num']  ,
        spt_klass_liter: props.editData['spt_klass_liter'].length==1? props.editData['spt_klass_liter'].toUpperCase() : props.editData['spt_klass_liter'] ,
        spt_klass_comment: props.editData['spt_klass_comment'] ,
        spt_klass_kolvo: props.editData['spt_klass_kolvo'] ,
        spt_klass_id: props.editData['spt_klass_id'] ,
        spt_klass_rez_type: t_type,
        spt_klass_date: props.editData['spt_klass_date'] ,
        spt_klass_oo_bd_id_adr: props.editData['spt_klass_oo_bd_id_adr'] ,
        spt_klass_oo_bd_id_adr_name: props.selectRows.find(e => e.id === props.editData['spt_klass_oo_bd_id_adr'])['name']   ,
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


</script>

<template>
    <v-dialog v-model="editShow" width="auto">
      <v-card width="400px" class="px-4">
        <v-card-title>Изменить</v-card-title>
        <v-card-text>
          Все ранее созданные коды после сохранения будут аннулированы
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
      <h6 class="text-h6">Регистрация класса/группы</h6>
      <VSpacer />
      
      <!-- 👉 Close btn -->
      <VBtn variant="tonal" color="default" icon size="32" class="rounded" @click="closeNavigationDrawer">
        <VIcon size="18" icon="tabler-x" />
      </VBtn>
    </div>
    <PerfectScrollbar :options="{ wheelPropagation: false }">
      <VCard flat>
        <VCardText>
          <h6 v-if="props.editData['is_edit']" class="text-h6 text-error mb-6">Обратите внимание, что все ранее созданные коды после сохранения будут аннулированы</h6>
          <!-- 👉 Form -->
          <VForm ref="refForm" v-model="isFormValid" @submit.prevent="onSubmit">
  
            <VRow>
              <VCol cols="12">
              <VSelect  class="" item-title="name" item-text="name" item-value="id" label="Адрес расположения класса/группы"
                :items="props.selectRows"   v-model="props.editData['spt_klass_oo_bd_id_adr']"  
                variant="outlined"></VSelect>
              </VCol>

              <VCol cols="12">
                <VTextField v-model="props.editData['spt_klass_date']" :rules="[requiredValidator]" type="date"
                  label="Дата проведения тестирования" />
              </VCol>

              <v-radio-group v-model="props.editData['std_type']"  inline label="Категория тестируемых" class="mt-5">
                  <v-radio label="Учащиеся" value="1"></v-radio>
                  <v-radio label="Студенты" value="2"></v-radio>
                </v-radio-group>

              <VCol cols="12" v-if="props.editData['std_type']=== '1'">
                <VTextField v-model="props.editData['spt_klass_num']" placeholder="7-12" :rules="[requiredValidator, klassValidator]"
                  label="Номер класса" />
              </VCol>
              <VCol cols="12" v-else>
                <VTextField v-model="props.editData['spt_klass_num']" placeholder="1-5" :rules="[requiredValidator,courseValidator]"
                  label="Курс" />
              </VCol>


              <VCol cols="12" v-if="props.editData['std_type'] === '1'">
                <VTextField class="liter" v-model="props.editData['spt_klass_liter']"  :rules="[requiredValidator, russianoneValidator]"
                  label="Литер (русские буквы)" />
              </VCol>
              <VCol cols="12" v-else>
                <VTextField class="" v-model="props.editData['spt_klass_liter']"  placeholder="русские/латинсикие буквы и цифры" :rules="[requiredValidator]"
                  label="Группа" />
              </VCol>


              <VCol cols="12">
                <VTextField v-model="props.editData['spt_klass_kolvo']" :rules="[requiredValidator, integerValidator]"
                  label="Количество детей в классе/группе" />
              </VCol>


              <VCol cols="12">
                <VTextField v-model="props.editData['spt_klass_comment']" :rules="[]" label="Комментарий" />
              </VCol>

          
              <VCol cols="12">

                <span v-if="props.editData['std_type'] === '2'"> Форма С-170 (Студены)</span>
                <span v-else-if="props.editData['spt_klass_num'] <=9"> Форма А-130 (Учащиеся)7-9 классы</span>
                <span v-else> Форма Б-170 (Учащиеся)10-12 классы</span>

        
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
