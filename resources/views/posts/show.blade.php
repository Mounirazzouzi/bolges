<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <a href="{{route('index')}}">posts</a>
    <table border="1">
       <tr>
        <td>ID</td>
        <td>Titre</td>
        <td>Auteur</td>
        <td>Date</td>
        <td>Actions</td>
       </tr>
   
    
        <tr>
            <td>#{{$post['id']}}</td>
            <td> {{$post['title']}}</td>
            <td> {{$post['auteur']}}</td>
            <td> {{$post['created_at']}}</td>
            <td> <a href="/posts/{{$post['slug']}}">show</a></td>
        </tr>
  
</table>
</body>
</html>