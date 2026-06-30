<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายชื่อผู้ใช้งาน</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <style>
        body { font-family: sans-serif; padding: 30px; background-color: #f8f9fa; }
        .table-container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { margin-bottom: 20px; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: center; }
        th { background-color: #3498db; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f1f1f1; }
         .button-group{
            display: flex;           
            flex-direction: row;     
            gap: 6px;                 
            justify-content: center;  
            align-items: center;
        }
        .btnupdate{ background-color: #3498db; border: 1px solid #ddd;   padding: 3px;  border-radius: 8px;margin: 3px;height: 40px;color : #ffffff; width: 80px;}
        .btndelete{
            background-color: #BA0B0B;
            border: 0px;
            padding: 3px;
            border-radius: 8px;
            height: 40px;
            color: #ffffff;
            width: 80px;
        }
        .modal {
            display: none; /* ซ่อนไว้ก่อนเริ่มต้น */
            position: fixed;
            z-index: 999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5); /* มืดสลัวๆ แบบโมเดิร์น */
        }
        .modal-body {
            background: #ffffff;
            margin: 10% auto; /* 🌟 แก้ไข: ย้ายลงมาจากขอบบน 10% */
            padding: 25px;
            border: 1px solid #ccc; /* 🌟 แก้ไขไวยากรณ์ */
            width: 100%;
            max-width: 450px; /* จำกัดขนาดการ์ดไม่ให้ใหญ่เกินไป */
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        .close:hover { color: #333; }

        /* จัดระเบียบช่องกรอกใน Modal */
        .modal-form-group { margin-bottom: 15px; }
        .modal-form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        .modal-input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .btn-submit-update { width: 100%; background-color: #2ecc71; color: white; border: none; padding: 12px; border-radius: 6px; font-size: 16px; cursor: pointer; margin-top: 10px; }
        .btn-submit-update:hover { background-color: #27ae60; }
        
    </style>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

    <div class="table-container">
        <h2>รายชื่อผู้ใช้งานทั้งหมด (DataTables)     </h2>
        <table id="myUserTable" class="display" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ชื่อ</th>
                    <th>อีเมล</th>
                    <th>วันที่สร้าง</th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="userDataTable">
               
            </tbody>
        </table>
    </div> 

    <div id="updateModal" class="modal">
        <div class="modal-body">
            <span class="close" onclick="closeModal()">&times;</span>
            <h3 style="margin-bottom: 20px; color: #333;">แก้ไขข้อมูลผู้ใช้งาน</h3>
            
            <form id="updateUserForm">
                <input type="hidden" id="edit_userid">

                <div class="modal-form-group">
                    <label>ชื่อผู้ใช้งาน</label>
                    <input type="text" id="edit_name" class="modal-input" placeholder="กรอกชื่อใหม่" required>
                </div>
                <div class="modal-form-group">
                    <label>อีเมล</label>
                    <input type="email" id="edit_email" class="modal-input" placeholder="กรอกอีเมลใหม่" required>
                </div>
                <button type="submit" class="btn-submit-update">บันทึกการเปลี่ยนแปลง</button>
            </form>
        </div>
    </div>

    <script>
        $(document).ready(function(){
            fetchData();
            $('#updateUserForm').on('submit', function(e) {
                e.preventDefault();
                submitUpdateData();
            });
        });
        const modal = document.getElementById("modal");
        
        function fetchData (){
            $.ajax({
                url: 'api/User/showUser',
                type: 'GET',
                dataType: 'json',
                success: function(response){
                    const res = response.data;
                    userDataTable(res);
                },
                error: function(xhr,status,error){
                    console.log('เกิดข้อผิดพลาด');
                }
            })
        }
        function userDataTable(usersData){
            const userDataTable =  $('#userDataTable');
            userDataTable.empty();
            $.each(usersData , function(index,data){
               const table = `
               <tr>
                    <td>${data.id}</td>
                    <td>${data.name}</td>
                    <td>${data.email}</td>
                    <td>${data.created_at}</td>
                    <td class="button-group" >
                    <button type="button" id="update" onclick="openUpdate('${data.id}', '${data.name}','${data.email}')" class="btnupdate">แก้ไขข้อมูล</button>
                    <button type="button" id="delete" onclick="deleteUser('${data.id}')" class="btndelete">ลบข้อมูล</button>
                    <button type="button" id="delete" onclick="deleteUserReal('${data.id}')" class="btndelete">ลบข้อมูลจริง</button>
                    </td>
               </tr>
               ` ;
                userDataTable.append(table);
            });
        }
        function openUpdate(id, name, email) {
            $('#edit_userid').val(id);
            $('#edit_name').val(name);
            $('#edit_email').val(email);
            $('#updateModal').fadeIn(200);
        }
        function closeModal() {
            $('#updateModal').fadeOut(200);
        }
        window.onclick = function(event) {
            const modal = document.getElementById("updateModal");
            if (event.target == modal) {
                closeModal();
            }
        }
        function submitUpdateData() {
            const id = $('#edit_userid').val();
            const updatedData = {
                name: $('#edit_name').val(),
                email: $('#edit_email').val(),
            };
            $.ajax({
                url: 'api/User/updateUser/' + id,
                type: 'PUT',
                data: updatedData,
                success: function(response) {
                    alert('อัปเดตข้อมูลสำเร็จ!');
                    closeModal();
                    fetchData(); // ดึงตารางมาโหลดใหม่ให้เห็นค่าอัปเดตล่าสุด
                }
            });
            closeModal();
        }
        function deleteUser(id){
            if(confirm('คุณต้องการลบข้อมูลผู้ใช้งาน ID: ' + id + ' ใช่หรือไม่?')) {
                $.ajax({
                url: 'api/User/delete/' + id,
                type: 'DELETE',
                success: function(response) {
                    alert('ลบผู้ใช้งานสำเร็จ');
                    fetchData();
                }
            })
            }
        }
        function deleteUserReal(id){
            if(confirm('คุณต้องการลบข้อมูลผู้ใช้งาน ID: ' + id + ' ใช่หรือไม่?')) {
                $.ajax({
                url: 'api/User/deleteUser/' + id,
                type: 'DELETE',
                success: function(response) {
                    alert('ลบผู้ใช้งานสำเร็จ');
                    fetchData();
                }
            })
            }
        }
    </script>
</body>
</html>