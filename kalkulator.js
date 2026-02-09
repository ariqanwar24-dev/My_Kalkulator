let layar= document.getElementById('display')

    function tambahKarakter (karakter) {
        if(layar.innerText ==='0') {
            layar.innerText = karakter;
        } else {
            layar.innerText += karakter;
        }
    }

   function hapusSemua () {
    layar.innerText ='0';
   }

    function hapusSatu () {
        let isi = layar.innerText;
        if (isi.length > 1) {
            layar.innerText = isi.substring(0, isi.length - 1);
        } else {
            layar.innerText = '0';
        }
    }

    function hitungHasil () {
        try {
             
            layar.innerText = eval (layar.innerText);
        } catch (error) {
            layar.innertext = "error";

        }
    }