@if($data->sex==1)
@php
  $sex= "М"
  @endphp
@else
@php
  $sex= "Ж"
@endphp
@endif
@php
    $factors = [];


  for( $i = 1; $i < 18; $i++) { if(isset($data->decode->$i->faktor_name) && $data->decode->$i->faktor_name!='Шкала лжи' )
    {
    if (!isset($factors[$data->decode->$i->faktor_name])) $factors[$data->decode->$i->faktor_name] = [];
    $element = [];

    $element['scale_name'] = $data->decode->$i->scale_name;
    $element['stan'] =$data->decode->$i->stan;
    $element['stan_rez_txt'] = $data->decode->$i->stan_rez_txt;
    $element['scale_name_full'] = $data->decode->$i->scale_name_full;
    $factors[$data->decode->$i->faktor_name][]=$element;
    }
   }

@endphp


  <table>
    <tbody>
    <tr>
      <td colspan="2" class="font-weight-semibold text-base text-center" >
        Год: {{ $data->year_name }}
      </td>
      <td colspan="2" class="font-weight-semibold text-base text-center" >
        {{ $data->oo_name }}
      </td>
    </tr>
    <tr>
      <td colspan="2" class="font-weight-semibold text-base text-center" >
        Класс/группа: {{ $data->klass_name }}
      </td>
      <td colspan="2" class="font-weight-semibold text-base text-center" >
        Пол: {{ $sex }}
      </td>
      <td colspan="2" class="font-weight-semibold text-base text-center" >
        id: {{ $data->kodt }}
      </td>
    </tr>
    <tr>
      <td colspan="2" class="font-weight-semibold text-base text-center" >
        Вероятность:
      </td>
    </tr>
    <tr>
      <td colspan="10" class="font-weight-semibold text-base text-center" >
         {{ $data->decode->common_rezult_prob }}
      </td>
    </tr>
    <tr>
      <td colspan="10" rowspan="5" class="font-weight-semibold text-base text-center ">
        Развернуто: {{ $data->decode->common_rezult_txt }}
      </td>
    </tr>
    <tr>
    </tr>
    <tr>
    </tr>
    <tr>
    </tr>
    <tr>
    </tr>
    @foreach($factors as $key => $factor)
      <tr>
        <td colspan="2" class="font-weight-semibold text-base text-center" >
          Фактор {{ $key }}
        </td>
      </tr>
      @foreach($factor as $index => $fact)
        <tr>
          <td class="font-weight-semibold text-base ">СТЭН</td>
          <td class="font-weight-semibold ">{{ $fact['scale_name_full'] }}</td>
        </tr>
        <tr>
          <td class="font-weight-semibold text-base text-center">{{ $fact['stan'] }}</td>
          <td class="pa-1 ">
            <span class=" ">{{ $fact['stan_rez_txt'] }}</span>
          </td>
        </tr>
        @endforeach
      @endforeach

    </tbody>
  </table>
