<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Posts List</h1>
    <div class="">
        <input type="search" placeholder="Search posts...">
        <input type="submit" value="Search">
        <input type="reset" value="Reset">
    </div>
    <table border="1">
       <tr>
        <td>ID</td>
        <td>Titre</td>
        <td>Auteur</td>
        <td>Date</td>
        <td>Actions</td>
       </tr>
   
    @foreach ($posts as $post)
        <tr>
            <td>#{{$post['id']}}</td>
            <td> {{$post['title']}}</td>
            <td> {{$post['auteur']}}</td>
            <td> {{$post['created_at']}}</td>
            <td> 
                <a href="/posts/{{$post['slug']}}">show</a>
                <a href="/posts/{{$post['slug']}}/edit">edit</a>
                <form action="/posts/{{$post['slug']}}" method="post" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">delete</button>
                </form>
            </td>
        </tr>
    @endforeach 
</table>
</body>
</html>