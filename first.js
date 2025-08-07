  

  async function fetchUserData() {
  try {
    const response = await fetch('https://jsonplaceholder.typicode.com/users/1');
    const user = await response.json();
    console.log('User:', user);
  } catch (error) {
    console.log('Error fetching user:', error);
  }
}

fetchUserData();


 
   /*
   function getWeatherData(){

     return new Promise((resolve, reject) => {
     
      const flag = Math.random() > 0.3;

      setTimeout(()=>{

        if(flag){
          resolve({lang: 90.2, lat : 88.2, condition: 'sunny'});
        }
        else{
          reject('Failed to get data');
        }

       }, 2000);
     });
   }


   async function getWeatherInfo(){
     
     try{

       const result = await getWeatherData();
       console.log('weather data : ', result.condition);

     }catch(error){
        console.log('Error ', error);
     }


  }

  getWeatherInfo();


const myPromise = new Promise((resolve,reject) => {

    let flag = true;

    if(flag){
      resolve('data found');
    }
    else{
      reject('data not found');
    }

});



   myPromise
       .then((message) => {

          console.log("Success : ", message);
       })
       .catch((error) => {

          console.log("Erro : ", error);
       });



   console.log("before");

   setTimeout(()=>{ console.log('after 2000 ms')}, 2000);

   let count = 0;

   const interval =  setInterval(() => {

   count++;
   console.log(`count: ${count}`);

   if(count == 3) clearInterval(interval)

   },500);

 
  const langList = document.getElementById('langList');
  const outputId = document.getElementById('outputId');
  const loginForm = document.getElementById('loginForm');

  langList.addEventListener('click', (e)=> {

     outputId.textContent =  e.target.textContent;

  });

   

   loginForm.addEventListener('submit', (event) =>{
    
       event.preventDefault();

       alert("Form submitted");

   });

   const searchId = document.getElementById('searchId');
   


   searchId.addEventListener('input', (e) => {
    
      outputId.textContent = e.target.value;


       console.log('Typeing : ',  e.target.value);

   });

   */