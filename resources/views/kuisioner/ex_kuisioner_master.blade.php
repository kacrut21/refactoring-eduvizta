<!-- ***
**
*
Author 
Name 	: Cecep Rokani 
Email 	: cecepfahriazal1997@gmail.com
Hp 		: 087272626955
Pin BBM : D313B4D0
*
**
***-->

<h5><center>{{ strtoupper('Daftar Data Master Kuisioner') }}</center></h5>
{!! cetak_header_excel() !!}
<table border="1">
    <thead>
        <tr>
            <th class="center" width="5%">No.</th>
            <th width="30%">Pernyataan</th>
            <th width="30%">Statement</th>
            <th width="15%">Kategori</th>
            <th width="10%">Tipe Quiz</th>
            <th width="10%">Urut</th>
        </tr>
    </thead>
    <tbody>
        @php $no = 0; @endphp
        @foreach($query as $row)
            @php $row = (object) $row; @endphp
            <tr>
                <td align="center">{{ ++$no }}.</td>
                <td>{{ $row->Pernyataan ?? '' }}</td>
                <td>{{ $row->Statement ?? '-' }}</td>
                <td>{{ $row->Kategori ?? '' }}</td>
                <td align="center">{{ $row->TipeQuis ?? '' }}</td>
                <td align="center">{{ $row->Urut ?? '' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
