<script setup>



const props = defineProps({

  selectRows:  {
    type:Array
  },

  columnNames:  {
    type:Array
  },

  paginationData:  {
    type:Array
  },

  sum1Data:  {
    type:String
  },

  sum2Data:  {
    type:String
  },

  sum3Data:  {
    type:String
  },

  tabId:  {
    type:Number
  },

})


const emit = defineEmits(["changePage",'report1','report2','report3','report4']);


const showpaginationData = computed(() => {
  const firstIndex = props.selectRows?.length
    ? (props.paginationData['currentPage'] - 1) * props.paginationData['rowPerPage'] + 1
    : 0
  const lastIndex =
    props.selectRows?.length + (props.paginationData['currentPage'] - 1) * props.paginationData['rowPerPage']

  return `Показано с ${firstIndex} по ${lastIndex} строки из ${props.paginationData['total']}`
})




</script>

<template>
    <div class="d-flex gap-5">

        <VAlert class="pa-2" color="error" v-if="props.tabId < 3 ">
            <VRow>
                <VCol cols="8" class="d-flex flex-column">
                    <span class=" white-text"><span class="text-h4 white-text">{{ props.sum1Data }}</span> &nbsp;&nbsp;&nbsp;
                        организаций</span>
                    <span class=" white-text " v-if="props.tabId == 1">Не приступили к планированию </span>
                    <span class=" white-text " v-else>Не приступили к проведению </span>
                </VCol>
                <VCol cols="4" class="my-auto">
                    <span class=" white-text text-decoration-underline cursor-pointer"  @click="emit('report1')" href="">Отчёт</span>
                </VCol>
            </VRow>
        </VAlert>
        <VAlert class="pa-2" color="error">
            <VRow>
                <VCol cols="8" class="d-flex flex-column">
                    <span class=" white-text"><span class="text-h4 white-text">{{ props.sum2Data }}</span> &nbsp;&nbsp;&nbsp;
                        организаций</span>
                    <span class=" white-text " v-if="props.tabId == 1">Показатели ниже показателей по региону</span>
                    <span class=" white-text " v-else-if="props.tabId == 2">Низкие показатели прохождения СПТ</span>
                    <span class=" white-text " v-else-if="props.tabId == 3">Высокие показатели отказов</span>
                    <span class=" white-text " v-else>Высокие показатели сопротивления</span>
                </VCol>
                <VCol cols="4" class="my-auto">
                    <span class=" white-text text-decoration-underline cursor-pointer"  @click="emit('report2')" href="">Отчёт</span>
                </VCol>
            </VRow>
        </VAlert>
        <VAlert class="pa-2" color="success">
            <VRow>
                <VCol cols="8" class="d-flex flex-column">
                    <span class=" white-text"><span class="text-h4 white-text">{{ props.sum3Data }}</span> &nbsp;&nbsp;&nbsp;
                        организаций</span>
                    <span class=" white-text"  v-if="props.tabId == 1">Внесли данные в план-график</span>
                    <span class=" white-text "  v-else-if="props.tabId == 2">Провели СПТ</span>
                    <span class=" white-text "  v-else-if="props.tabId == 3">Низкие показатели отказов</span>
                    <span class=" white-text "  v-else>Низкие показатели сопротивления</span>
                </VCol>
                <VCol cols="4" class="my-auto">
                    <span class=" white-text text-decoration-underline cursor-pointer"   @click="emit('report3')" href="">Отчёт</span>
                </VCol>
            </VRow>
        </VAlert>
    </div>
    <p class="text-primary mt-10">Статистика по планированию СПТ (сопоставление контингента с планом) - срок до 15.10</p>




    <VCard>

        <VCardText class="d-flex flex-wrap py-4 gap-4">
            <div class="me-3" style="width: 80px">
                <VSelect v-model="props.paginationData['rowPerPage']" density="compact" variant="outlined" :items="[10, 20, 30, 50]" />
            </div>

            <div class="d-flex align-center justify-end flex-wrap gap-2 ms-auto">
                  <VBtn density="compact" class="" color="success"  @click="emit('report4')"
                    >
                    Отчет
                </VBtn>
            </div>
        </VCardText>

        <VDivider />

        <VTable class="text-no-wrap">
            <!-- 👉 table head -->
            <thead>
                <tr>
                    <th v-for="col in props.columnNames" scope="col">{{ col }}</th>
                </tr>
            </thead>
            <!-- 👉 table body -->
            <tbody v-if="props.selectRows">
                <tr v-for="(row, index) in props.selectRows" style="height: 3.75rem" :key="index">
                    <td>
                        <span class="">{{ index }}</span>
                    </td>
                    <td>
                        <span class="">{{ row.n1 }}</span>
                    </td>

                    <td>
                        <span class="">{{ row.n2 }}</span>
                    </td>
                    
                    <td>
                        <span class="">{{ row.n3 }}</span>
                    </td>
                    <td>
                        <span class="">{{ row.n4 }}</span>
                    </td>
                    <td>
                        <span class="">{{ row.n5 }}</span>
                    </td>
                    <td>
                        <span class="">{{ row.n6 }}</span>
                    </td>
                    <td>
                        <span class="">{{ row.n7 }}</span>
                    </td>
                    <td>
                        <span class="">{{ row.n8 }}</span>
                    </td>

                </tr>
            </tbody>

            <!-- 👉 table footer  -->
            <tfoot v-show="!props.selectRows?.length">
                <tr>
                    <td colspan="7" class="text-center">Нет данных</td>
                </tr>
            </tfoot>
        </VTable>

        <VDivider />

        <VCardText class="d-flex align-center flex-wrap justify-space-between gap-4 py-3 px-5">
            <span class="text-sm text-disabled">
                {{ showpaginationData }}
            </span>

            <VPagination v-model="props.paginationData['currentPage']" size="small" :total-visible="5" :length="props.paginationData['totalPage']"
                @input="emit('changePage')" />
        </VCardText>
    </VCard>
</template>