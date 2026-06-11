@extends('layouts.app')
@section('content')
    <br>
  <div class="row g-2">
    <div class="col-12 col-md-6 col-lg-4">
        <form method="GET" >
           
        </form>
    </div>
</div>


    <div class="main-content">
        <div class="row">
            <div class="card-body custom-card-action p-0">

                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr class="border-b">
                                
                                <th scope="row">SI NO</th>
                                <th>URL</th>
                                <th>Generate QR Code</th>
                                <!--<th class="text-end">Actions</th>-->
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($qr as $i => $qrcode)

                            <tr>
                                <td>{{$i+1}}</td>
                                <td>
                                    {{$qrcode->url}}
                                </td>
                                <td>
                                     <a href="{{ route('qrcode.show', $qrcode->id) }}" class="btn btn-sm btn-outline-primary">
      Generate Your QR Code
  </a>
                                </td>

<!--                                <td class="text-end">-->
<!--  <div class="btn-group">-->
<!--    <a href="{{ route('qrcode.edit', $qrcode->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>-->

<!--    <form action="{{ route('qrcode.destroy', $qrcode->id) }}" method="POST"-->
<!--          onsubmit="return confirm('Delete this QR?')" class="d-inline">-->
<!--      @csrf-->
<!--      @method('DELETE')-->
<!--      <button class="btn btn-sm btn-outline-danger">Delete</button>-->
<!--    </form>-->
<!--  </div>-->
<!--</td>-->

                            </tr>
                                
                            @endforeach
                          
                        </tbody>
                    </table>

                    
                </div>
            </div>
        </div>
    </div>
    <!-- [ Main Content ] end -->
@endsection
