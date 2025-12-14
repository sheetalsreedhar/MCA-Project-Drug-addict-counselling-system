function error_message(id,message){
	document.getElementById(id).innerHTML=message;
}

function validate(){
	var username= document.getElementById("email");
	var password= document.getElementById("password");
	var usernamevalue= username.value;
	var passwordvalue= password.value; 
	var np=/^[a-zA-Z]+$/;
	var pwd=/(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6}/;
	
	if(usernamevalue==""){
		username.style.border= "1px solid #ff8471";
		error_message("un_err_msg","this field cannot be empty");
	}
	else if(usernamevalue.length<6){
		username.style.border= "1px solid #ff8471";
		error_message("un_err_msg","please enter the valid username");

	}
	else if(np.test(usernamevalue)==false){
		username.style.border= "1px solid #ff8471";
		error_message("un_err_msg","please enter only alphabets in username");
	}
	else{
		username.style.border= "1px solid ##7b5be4";
		error_message("un_err_msg"," ");
	}
	
	if(passwordvalue==""){
		password.style.border= "1px solid #ff8471";
		error_message("pw_err_msg","this field cannot be empty");
	
	}
	else if(passwordvalue.length<6){
		password.style.border= "1px solid #ff8471";
		error_message("pw_err_msg","please enter the valid password");

	}
	else if(pwd.test(passwordvalue)==false)
	{
	  password.style.border= "1px solid #ff8471";
		error_message("pw_err_msg","password must contains atleast one uppercase, one lowercase and one digit");
	}
		else{
		password.style.border= "1px solid ##7b5be4";
		error_message("pw_err_msg"," ");
	}

	if(usernamevalue=="" || passwordvalue==""|| usernamevalue.length<6 || passwordvalue.length<6 || np.test(usernamevalue)==false || pwd.test(passwordvalue)==false){
		return false;
	}
	else{
		return true;
	}
}


var input_items= document.querySelectorAll(".input");
input_items.forEach((input_item,input_index)=>{
	input_item.addEventListener("input",()=>{
		if(input_item.value.length==0){
			input_item.style.border= "1 px solid #ff8471";
			input_item.parentElement.nextElementSibling.innerText="this field cannot be empty";
		}
		else{
			input_item.style.border="1px solid #7b5be4";
			input_item.parentElement.nextElementSibling.innerText="";
		
		}
	})
})