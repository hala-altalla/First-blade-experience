<h1 style="color:cadetblue">{{ $name }}</h1>
<br>
<h1 style="color: blueviolet"> the users </h1>

<table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">name</th>
      <th scope="col">email</th>
    </tr>
  </thead>
  <tbody>
    @forelse($users as $user)
    <tr>
        <td>{{ $loop->iteration }}</td>
      <td>{{$user->name}}</td>
      <td>{{$user->email}}</td>
    </tr>
    <tr>
   @empty
    </tr>
    <tr>

    </tr>
    @endforelse
  </tbody>
</table>
