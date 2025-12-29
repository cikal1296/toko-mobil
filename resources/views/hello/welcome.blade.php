<div class="bg-red-500 text-white p-4"
 @class(['inicss', 'kedua' => $negara == 'indonesia'])
 @style([
    'background-color: blue;' => $negara == 'indonesia',
 ])
 >
    @verbatim
        
    
 <p>nama saya {{ strtoupper($nama) }} umur saya {{ $umur }}</p>
 <p>&copy; {{ strtoupper(date('M')) }}</p>
 <p>&copy; {{ $title }}</p>
<p>&copy; {!! $job !!}</p>
 <p>{{ PHP_VERSION }}</p>
@endverbatim        
 <p>nama :{{ $nama }}</p>
 <p>umur :{{ $umur }}</p>
 <p>hobi :{{ Js::from($hobi) }}</p>
 <p>pekerjaan :{!! $job !!}</p>
 @foreach([1,2,3,4,5,7,8,9,5] as $item)
 @if($item == 8)
 @break
 @endif
 <p>angka :{{ $item }}</p>
 @endforeach

 @foreach ([1,2,3,4,55,6,7,7,7] as $n )
 @continue($n == 55)
     {{ $n }}
 @endforeach

 @foreach ($hobi as $nama )
     {{ $nama }}
 @endforeach
</div>

@php
    $cars = [1,2,3,4,5,6,7,8,9];
@endphp

@foreach ($cars as $car )
    @include('car.view', ['car' => $car])
@endforeach
@include('shared.alert',  [ 'color' => 'red',   'message' => 'ini adalah pesan alert'])
@each('car.view',$cars ,'car', 'car.empty' )
@include('shared.button', ['warna' =>'blue', 'teks' => 'kirim', 'warnaTeks'=>'white'])
@includeif('shared.search_form', ['warna' =>'blue', 'teks' => 'kirim', 'warnaTeks'=>'white'])
