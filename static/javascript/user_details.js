
  const birthdateInput = document.getElementById('birthdate');
        

  birthdateInput.addEventListener('change', function() {
     
      const today = new Date();
     
      const birthdate = new Date(this.value);
   
      let age = today.getFullYear() - birthdate.getFullYear();
     
      const monthDiff = today.getMonth() - birthdate.getMonth();
      if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthdate.getDate())) {
          age--;
      }
     
      document.getElementById('age').value = age;
  });


   
  