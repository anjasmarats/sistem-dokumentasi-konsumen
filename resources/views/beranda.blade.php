<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>
<body>
	<h2>hello world</h2>

	<table class="table">
		<thead>
			<tr class="table-dark">
				<th>No</th>
				<th>Nama</th>
				<th>Jenis Kelamin</th>
				<th>Nomor HP</th>
				<th>Alamat</th>
			</tr>
		</thead>
		<tbody>
			@foreach($konsumen as $k => $v)
			<tr>
				<td>{{$k}}</td>
				<td>{{$v->nama}}</td>
				<td>{{$v->jenis_kelamin}}</td>
				<td>{{$v->nomor_hp}}</td>
				<td>{{$v->alamat}}</td>
			</tr>
			@endforeach
		</tbody>
	</table>

</body>
</html>