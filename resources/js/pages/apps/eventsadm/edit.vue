<script setup>
import { useServiceStore } from "@/views/apps/service/serviceStore";
import { useDropzone } from "vue3-dropzone";
import { Cropper } from 'vue-advanced-cropper'
import 'vue-advanced-cropper/dist/style.css';



const serviceStore = useServiceStore();
const router = useRouter();
const refVForm = ref()
const messageShow = ref(false);
const infoMessage = ref("");
const titleMessage = ref("");
const form = ref({})

const cropp = ref(null);

const img = ref('/images/data/carousel.jpg')

const { getRootProps, getInputProps, ...rest } = useDropzone({ onDrop ,accept:'image/jpeg, image/png',});


import {
  alphaDashValidator,
  emailValidator,
  requiredValidator,
  russianValidator,
  integerValidator
} from '@validators'
import { VRow } from "vuetify/lib/components/index.mjs";

const onSubmit = () => {
  refVForm.value?.validate().then(({ valid: isValid }) => {
    if (isValid) {
      console.log(form.value)
    }

  })
}

const formData = new FormData()
const files = ref([])

function getBase64(file) {
   var reader = new FileReader();
   reader.readAsDataURL(file);
   reader.onload = function () {
    // console.log(reader.result);
   };
   reader.onerror = function (error) {
     console.log('Error: ', error);
   };
}

function onDrop(acceptFiles, rejectReasons) {
 // console.log(acceptFiles); // saveFiles as callback
  for (var x = 0; x < acceptFiles.length; x++) {
    formData.append("files[]", acceptFiles[x]);

    console.log(acceptFiles[x])

    const blob = URL.createObjectURL(acceptFiles[x]);
    const reader = new FileReader();
    reader.onload = (e) => {
					
      img.value = blob
//						type: getMimeType(e.target.result, files[0].type),
					
				};
				// Start the reader job - read file as a data url (base64 format)
				reader.readAsArrayBuffer(acceptFiles[x]);

    files.value.push(acceptFiles[x].name)
  }
  console.log(formData); // saveFiles as callback*/

 


}

function readFile(event) {
  
  console.log(event.target.result);
  img.value=event.target.result
}

const change = ({coordinates, canvas}) => {
 /*// console.log( canvas)
 canvas.toBlob(function(blob) {
   formData.append('files[]', blob, 'filename.png');

  files.value.push('filename.png')
  //console.log(formData)
  for (var pair of formData.entries())
    {
      var reader = new FileReader();
  reader.addEventListener('load', readFile);
  reader.readAsText(pair[1]);
    //console.log(pair[1].toBlob())
    }


});
**/

}




const crop = () => {
  const { coordinates, canvas, } = cropp.value.getResult();

  img.value = canvas.toDataURL();

 /* canvas.toBlob(function(blob) {
   formData('files[]', blob, 'filename.png');

 // files.value.push('filename.png')
 //console.log(formData)
    });*/


		

}


</script>

<template>
  <section class="page container">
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

    <VForm ref="refVForm" @submit.prevent="onSubmit">

      <VRow class="mt-3">
        <VCol cols="12" lg="7" class="">

          <VRow class="">
            <VCol cols="12" sm="6" class="d-flex gap-4">
              <VSelect :rules="[requiredValidator]" class="" :items="['Тот', 'Этот']" v-model="form.format">
                <template #label>
                  Формат <span class="red-color"><strong> * </strong></span>
                </template>
              </VSelect>

              <VSelect class="" :rules="[requiredValidator]" :items="['Профиль', 'Фас']" v-model="form.type">
                <template #label>
                  Тип <span class="red-color"><strong> * </strong></span>
                </template>
              </VSelect>

            </VCol>
            <VCol cols="12" sm="6" class="d-flex gap-4">
              <VSelect label="Возраст" class="" :items="['0+','6+' ,'12+','16+','18+']" v-model="form.age" />
              <VTextField clearable class="" placeholder="от..." label="Стоимость" variant="outlined"
                v-model="form.price" />
            </VCol>
          </VRow>


          <VRow class="">
            <VCol cols="12" md="6" class="d-flex gap-4">
              <VTextField clearable class="" type="date" :rules="[requiredValidator]" variant="outlined"
                v-model="form.datebegin">
                <template #label>
                  Дата начала <span class="red-color"><strong> * </strong></span>
                </template>
              </VTextField>

              <VTextField clearable class="" type="time" :rules="[requiredValidator]" variant="outlined"
                v-model="form.timebegin">
                <template #label>
                  Время начала <span class="red-color"><strong> * </strong></span>
                </template>
              </VTextField>

            </VCol>
            <VCol cols="12" md="6" class="d-flex gap-4">
              <VTextField clearable class="" type="date" label="Дата завершения" variant="outlined"
                v-model="form.dateend" />
              <VTextField clearable class="" type="time" label="Время завершения" variant="outlined"
                v-model="form.timeend" />

            </VCol>
          </VRow>

          <VRow class="">
            <VCol cols="12" class="d-flex gap-4">
              <VSelect label="Адрес проведения мероприятия" class="" :items="['Москва', 'Петербург']"
                v-model="form.address" />
            </VCol>
          </VRow>

          <VRow class="">
            <VCol cols="12" sm="6" class="d-flex gap-4">
              <VTextField clearable class="" placeholder="Дом Булгакова" label="Название места проведения"
                variant="outlined" v-model="form.place" />
            </VCol>
            <VCol cols="12" sm="6" class="d-flex gap-4">
              <VTextField clearable class="" placeholder="https://..." label="Ссылка на сайт" variant="outlined"
                v-model="form.site" />
            </VCol>
          </VRow>



          <VRow class="">
            <VCol cols="12" sm="6" class="d-flex gap-4">
              <VTextField clearable class="" placeholder="https://..." label="Ссылка на билетного оператора"
                variant="outlined" v-model="form.tickets" />
            </VCol>
            <VCol cols="12" sm="6" class="d-flex gap-4">
              <VTextField clearable class="" placeholder="https://..." label="Ссылка на видео" variant="outlined"
                v-model="form.video" />
            </VCol>
          </VRow>



          <VRow class="">
            <VCol cols="12" class="d-flex gap-4">
              <VSelect label="С участием (множественный выбор)" multiple class="" :items="['Загладин', 'Иванов']"
                v-model="form.participants" />
            </VCol>
          </VRow>


          <VRow class="">
            <VCol cols="12" class="d-flex gap-4">
              <VSelect multiple label="Партнеры" class="" :items="['Загладин', 'Иванов', 'Петров', 'Сидоров']"
                v-model="form.partners" />
            </VCol>
          </VRow>

          <VRow class="">
            <VCol cols="6" class="">
              <VCheckbox label="Карусель" inline v-model="form.carousel" />
            </VCol>

            <VCol cols="6" class="d-flex gap-4">
              <VTextField label="Количество участников" type="number" class="" v-model="form.userscout" />
            </VCol>
          </VRow>


          <VRow>
            <VCol cols="12">
              <div v-bind="getRootProps()" class="drag-files pa-5">
                <input v-bind="getInputProps()" />

                <p v-if="rest.isDragActive.value" class="text-center">Бросьте сюда ...</p>
                <p v-else class="text-center">Перетащите сюда файлы или выберите их на устройстве</p>
                <VBtn @click="rest.open" variant="flat" color="#602699" rounded="0"  class="d-flex mx-auto">Открыть</VBtn>
                {{ files }}
              </div>

            </VCol>

          </VRow>


          <VRow>
            <VCol cols="12" class="d-flex flex-column">
              <div>
              <cropper ref="cropp"
                     class="h-100"
                      :src="img"
                         :stencil-props="{
                            aspectRatio: 500/147
                           }"
                  @change="change"
  ></cropper>
              </div>

  <VBtn  variant="flat" color="#602699" rounded="0" class="mx-auto mt-5 " @click="crop">
    Обрезать
  </VBtn>
            </VCol>

          </VRow>




        </VCol>



        <VCol cols="12" lg="5">

          <VRow class="">
            <VCol cols="12" class="d-flex gap-4">
              <VTextField clearable class="" :rules="[requiredValidator]" v-model="form.name">
                <template #label>
                  Название мероприятия <span class="red-color"><strong> * </strong></span>
                </template>
              </VTextField>
            </VCol>
          </VRow>


          <VRow class="">
            <VCol cols="12" class="d-flex gap-4">
              <VTextarea clearable class="" v-model="form.subline" label="Подстрочник"/>
            </VCol>
          </VRow>


          <VRow class="">
            <VCol cols="12" class=" h-100">
              <VLabel> Анонс короткий<span class="red-color"><strong> * </strong></span></VLabel>
              <QuillEditor :rules="[requiredValidator]" content-type="html" toolbar="full"
                v-model:content="form.shortdesc" />
              <VTextField class="hide-field" :rules="[requiredValidator]" v-model="form.shortdesc" />
            </VCol>
          </VRow>


          <VRow class="">
            <VCol cols="12" class=" h-100">
              {{ form.fulldesk }}
              <VLabel> Анонс длинный<span class="red-color"><strong> * </strong></span></VLabel>
              <QuillEditor :rules="[requiredValidator]" content-type="html" toolbar="full"
                v-model:content="form.fulldesk" />
              <VTextField class="hide-field" :rules="[requiredValidator]" v-model="form.fulldesk" />
            </VCol>
          </VRow>


          <!--VRow class="">
            <VCol cols="12" class="">
              <VCheckbox label="Рассылка приглашений" inline />
            </VCol>
          </VRow-->





        </VCol>

      </VRow>


      <VRow class="mb-5 ">
        <VCol cols="12" md="6" class="d-flex">
          <span class="red-color"><strong> * Поля обязательные для заполнения </strong></span>

        </VCol>
        <VCol cols="12" md="6" class="d-flex">

          <VRow>
            <VCol cols="12" sm="4">
              <VBtn variant="outlined" block class="mx-auto">
                К списку мероприятий
              </VBtn>
            </VCol>
            <VCol cols="12" sm="4">
              <VBtn type="submit" block color="success" class="mx-auto">
                Предпросмотр
              </VBtn>
            </VCol>
            <VCol cols="12" sm="4">
              <VBtn type="submit" block color="success" class="mx-auto">
                Сохранить
              </VBtn>
            </VCol>
          </VRow>
        </VCol>

      </VRow>




    </VForm>
  </section>
</template>

<style lang="scss">
.page {
  .app-user-search-filter {
    inline-size: 31.6rem;
  }

  .text-capitalize {
    text-transform: capitalize;
  }

  .htmledit {
    min-height: 310px;

  }

  .user-list-name:not(:hover) {
    color: rgba(var(--v-theme-on-background), var(--v-high-emphasis-opacity));
  }

  .gray-color {
    font-family: Montserrat;
    font-size: 20px;
    font-weight: 700;
    line-height: 21px;
    letter-spacing: 0.16px;
    text-align: left;
    color: #999999;
  }

  .shadow {
    box-shadow: 20px 20px 0 #f1f1f1, 20px -20px 0 0 #f1f1f1, 0px 4px 20px 0px #0000000d;
    margin-top: 20px;
    margin-bottom: 40px;
  }
}

#tooltip-share {
  .v-overlay__content {
    pointer-events: initial;
    opacity: 0.8;

    a {
      color: white;
    }
  }
}
</style>
