document.addEventListener('DOMContentLoaded', function() {

 
    window.confirmDelete = function(itemName) {
       
        return confirm("Yakin ingin menghapus " + itemName + " ini? Tindakan ini tidak dapat dibatalkan.");
    }

   
    const formBarang = document.getElementById('form-barang'); // Pastikan form Anda memiliki ID ini

    if (formBarang) {
        formBarang.addEventListener('submit', function(e) {
            
           
            const namaBarang = document.getElementById('nama_barang');
            const jumlahStok = document.getElementById('jumlah_stok');
            const hargaBarang = document.getElementById('harga_barang');
            
            let isValid = true;
            
          
            document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
            
            
            if (namaBarang.value.trim() === "") {
                displayError(namaBarang, "Nama Barang tidak boleh kosong.");
                isValid = false;
            }

            
            const stokValue = parseInt(jumlahStok.value.trim());
            if (isNaN(stokValue) || stokValue < 0) {
                displayError(jumlahStok, "Stok harus berupa angka bilangan bulat positif.");
                isValid = false;
            }

           
            const hargaValue = parseFloat(hargaBarang.value.trim());
            if (isNaN(hargaValue) || hargaValue < 0) {
                displayError(hargaBarang, "Harga harus berupa angka dan tidak boleh negatif.");
                isValid = false;
            }

            
            if (!isValid) {
                e.preventDefault();
            }
        });
    }
    
    
    function displayError(inputElement, message) {
        
        let errorSpan = inputElement.nextElementSibling;

        
        if (!errorSpan || !errorSpan.classList.contains('error-message')) {
            errorSpan = document.createElement('span');
            errorSpan.classList.add('error-message');
            
            inputElement.parentNode.insertBefore(errorSpan, inputElement.nextSibling);
        }
        
        errorSpan.textContent = message;
    
        inputElement.classList.add('is-invalid');
    }
});