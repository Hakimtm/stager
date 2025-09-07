<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body> 
    
<form action="{{ route('postediteacher', $editeteachers->id) }}" method="post" enctype="multipart/form-data">

        @csrf
    <table>
        <caption><img src="{{ Storage::url('photos/'.$editeteachers->imager) }}" alt="" width="100px"/>
   <!------------------------------------------------------------->  
   <tr>
            <td> <label>Prénom</label></td>
            <td><input type="text" name="first_name" class="form-control" value="{{ old('first_name', $editeteachers->first_name) }}" required></td>
            <td> <label>Nom</label></td>
            <td><input type="text" name="last_name" class="form-control" value="{{ old('last_name', $editeteachers->last_name) }}" required></td>
        </tr>
    <!------------------------------------------------------------->
   <!------------------------------------------------------------->  
   <tr>
            <td> <label>Email</label></td>
            <td><input type="text" name="email" class="form-control" value="{{ old('email', $editeteachers->email) }}" required></td>
            <td> <label>Password</label></td>
            <td><input type="text" name="password" class="form-control" value="{{ old('password', $editeteachers->password) }}" required></td>
        </tr>
    <!------------------------------------------------------------->
   <!------------------------------------------------------------->  
   <tr>
            <td> <label>Phone_number</label></td>
            <td><input type="text" name="phone_number" class="form-control" value="{{ old('phone_number', $editeteachers->phone_number) }}" required></td>
            <td> <label>Address</label></td>
            <td><input type="text" name="address" class="form-control" value="{{ old('address', $editeteachers->address) }}" required></td>
        </tr>
    <!------------------------------------------------------------->
   <!------------------------------------------------------------->  
   <tr>
            <td> <label>Subject</label></td>
            <td><input type="text" name="subject" class="form-control" value="{{ old('subject', $editeteachers->subject) }}" required></td>
            <td> <label>Level</label></td>
            <td><input type="text" name="level" class="form-control" value="{{ old('level', $editeteachers->level) }}" required></td>
        </tr>
    <!------------------------------------------------------------->
   <!------------------------------------------------------------->  
   <tr>
            <td> <label>Hire_date</label></td>
            <td><input type="text" name="hire_date" class="form-control" value="{{ old('hire_date', $editeteachers->hire_date) }}" required></td>
            <td> <label>Status</label></td>
            <td><input type="text" name="status" class="form-control" value="{{ old('status', $editeteachers->status) }}" required></td>
        </tr>
    <!------------------------------------------------------------->
    </table>
    <button type="submit">Update</button>
    </form>
</body>
</html>