<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))

<script>

Swal.fire({

    icon: 'success',

    title: 'Success',

    text: "{{ session('success') }}",

    timer: 2500,

    showConfirmButton: false,

    toast: true,

    position: 'top-end'

});

</script>

@endif


@if(session('error'))

<script>

Swal.fire({

    icon: 'error',

    title: 'Error',

    text: "{{ session('error') }}",

    timer: 2500,

    showConfirmButton: false,

    toast: true,

    position: 'top-end'

});

</script>

@endif


@if($errors->any())

<script>

Swal.fire({

    icon:'warning',

    title:'Validation Error',

    html:`
        @foreach($errors->all() as $error)

            • {{ $error }} <br>

        @endforeach
    `

});

</script>

@endif