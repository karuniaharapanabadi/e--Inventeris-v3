
<!-- ============================================================== -->

<script>
        /****************************************
         *       Basic Table                   *
         ****************************************/
         $('#tabelKelas').DataTable({
                stateSave: true
            });
         $('#tsnp1').DataTable();
         $('#tsnp2').DataTable();
         $('#tsnp3').DataTable();
         $('#tsnp4').DataTable();
         $('#tsnp5').DataTable();
         $('#tsnp6').DataTable();
         $('#tsnp7').DataTable();
         $('#tsnp8').DataTable();
         $('#tsnp9').DataTable();
         $('#tsnp10').DataTable();
         $('#tsnp11').DataTable();
         $('#tsnp12').DataTable();
         $('#tsnp13').DataTable();
         $('#tsnp14').DataTable();

         //***********************************//
        // For select 2
        //***********************************//
        

     </script>

     <script>
         $(document).ready(function() {
            $('.select2').select2({
                dropdownParent: $('#my')
            });
         });
     </script>

     <!-- =================== -->
     <!-- tampilkan konfirmasi hapus kelas -->
     <!-- =================== -->
    

    <!-- =================== -->
    <!-- tampilkan konfirmasi hapus GTK -->
    <!-- =================== -->
    <script>
        mHapusGTK = $('#mHapusGTK');

        $('#tabelKelas').on('click','.hapusGTK', function(){
            id = $(this).data('id');
            namaKelas = $(this).data('namakls');
            
            $('#formHapusGTK [name="id"]').val(id);

            mHapusGTK.modal('show').on('shown.bs,modal');
        })
    </script>



    <!-- =================== -->
    <!-- tampilkan form ubah GTK -->
    <!-- =================== -->
    <script>
        modalUbahGTK = $('#modalUbahGTK');

        $('#tabelKelas').on('click','.ubahGTK', function(){
            id = $(this).data('id');
            
            $.ajax({
                url: '<?= base_url('index.php/get/ubahGTK') ?>',
                type: 'post',
                data: {id: id},
                dataType: 'json',
                success: function(data){

                    $('#formUbahGTK [name="idGTK"]').val(data[0].id_);
                    $('#formUbahGTK [name="identitas"]').val(data[0].identitas);
                    $('#formUbahGTK [name="nama"]').val(data[0].nama);
                    $('#formUbahGTK [name="xuser"]').val(data[0].xuser);
                    $('#formUbahGTK [name="level"]').val(data[0].level);

                    
                    modalUbahGTK.modal('show').on('shown.bs,modal');

                },
                error: function(data){
                    alert('error');
                }
            });

            
        })
    </script>


    

    

    



</body>

</html>