<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Comment Box</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
    }
    #commentList {
      margin-top: 20px;
    }

    .property_head{
      text-align: center;
      margin: 10px;
      background-color: #f0f0f0;
    }

    .property_list{
      padding: 10px;
      background-color: crimson;
      margin: 5px;

    }

    .property_input{

        padding: 10px;
        margin: 10px;
        background-color: #f0f0f0;
        align-items: center;

    }

    .property{

      display: flex;
      background-color: black;
      color: white;
      padding: 10px;
      margin-bottom: 5px;
      font-family: monospace;
      justify-content: space-between;
      align-items: center;
    }

    .remove_button{
       
       background-color: tomato;
       color: white;
       width: 60px;
       height: 30px;
       font-size: 13px;
       border: none;
       cursor: pointer;
       text-align: center;
       border-radius: 4px;

    }

    .comment_button {
      background-color: blueviolet;
      color: white;
      font-weight: bold;
      font-family: serif;
      border: none;
      padding: 5px 8px;
      cursor: pointer;
      height: 120%;
      width: 100px;
    }
  </style>
</head>
<body>

    <div>

       <h1 class="property_head"> Add New Property </h1>

       <input 
          type="text" 
          name="search" 
          id="searchId" 
          placeholder="find your next home" 
          style="padding: 10px; margin-bottom: 20px; background-color: darkgreen; color: white; font-family: monospace; font-weight: bold; width: 250px; border-radius: 15px;" 
          />


       <ol id="langList" style="background: darkblue; font-family: fantasy; margin: 20px; color: white; cursor: pointer;">
          <li style="padding: 10px;"> C++ </li>
          <li style="padding: 10px;"> JAVA </li>
          <li style="padding: 10px;"> Python </li>
          <li style="padding: 10px;"> PHP </li>

       </ol>


       <p id="outputId" style="background: yellow; padding: 20px; margin: 20px; "> </p>


       <form id="loginForm">
          <input type="text" name="username" id="username" placeholder="Enter username...." />
          <input type="password" name="password" id="password" placeholder="Enter password...." />
          <button>LOGIN</button>
       </form>
  

    </div>

  <script src="first.js"></script>

</body>
</html>
