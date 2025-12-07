<?php 

    require('../tala-backend/db_config.php');
    require('../admin/inc/essentials.php');
    adminLogin();

    if(isset($_POST['add_amenity']))
    {
        $frm_data = filteration($_POST);

        $img_r = uploadImage($_FILES['icon'],AMENITIES_FOLDER);

        if($img_r == 'inv_img'){
            echo $img_r;
        }
        else if($img_r == 'inv_size'){
            echo $img_r;
        }
        else if($img_r == 'upd_failed'){
            echo $img_r;
        }
        else{
            $q = "INSERT INTO `amenities`(`name`, `price`, `icon`, `description`) VALUES (?,?,?,?)";
            $values = [$frm_data['name'],$frm_data['price'],$img_r,$frm_data['desc']];
            $res = insert($q,$values,'siss');
            echo $res;
        }
    }

    if(isset($_POST['get_amenities']))
    {
        $res = selectAll('amenities');
        $i=1;
        $path = '../img/photos/';

        while($row = mysqli_fetch_assoc($res))
        {
            echo <<<data
                <tr class="align-middle">
                    <td>$i</td>
                    <td><img src="$path$row[icon]" width="100px"></td>
                    <td>$row[name]</td>
                    <td>₱$row[price]</td>
                    <td>$row[description]</td>
                    <td>
                        <button type="button" onclick="rem_amenity($row[id])" class="btn btn-danger btn-sm shadow-none">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </td>
                </tr>
            data;
            $i++;
        }
    }

    if(isset($_POST['rem_amenity']))
    {
        $frm_data = filteration($_POST);
        $values = [$frm_data['rem_amenity']];

        $pre_q = "SELECT * FROM `amenities` WHERE `id`=?";
        $res = select($pre_q,$values,'i');
        $img = mysqli_fetch_assoc($res);

        if($img && deleteImage($img['icon'],AMENITIES_FOLDER)){
            $q = "DELETE FROM `amenities` WHERE `id`=?";
            $res = delete($q,$values,'i');
            echo $res;
        }
        else if(!$img){
            // Amenity not found, consider it deleted
            echo 1;
        }
        else{
            echo 0;
        }
    }

    // Get single amenity for editing
    if(isset($_POST['get_amenity']))
    {
        $frm_data = filteration($_POST);
        $values = [$frm_data['amenity_id']];
        
        $q = "SELECT * FROM `amenities` WHERE `id`=?";
        $res = select($q,$values,'i');
        $row = mysqli_fetch_assoc($res);
        
        if($row){
            $path = '../img/photos/';
            $response = [
                'id' => $row['id'],
                'name' => $row['name'],
                'price' => $row['price'],
                'description' => $row['description'],
                'icon' => $row['icon'],
                'icon_path' => $path . $row['icon']
            ];
            echo json_encode($response);
        } else {
            echo json_encode(['error' => 'Amenity not found']);
        }
    }

    // Edit/Update amenity
    if(isset($_POST['edit_amenity']))
    {
        $frm_data = filteration($_POST);
        $amenity_id = $frm_data['amenity_id'];
        
        // Check if new image is uploaded
        if(isset($_FILES['icon']) && $_FILES['icon']['size'] > 0){
            // Get old image first
            $pre_q = "SELECT `icon` FROM `amenities` WHERE `id`=?";
            $pre_res = select($pre_q, [$amenity_id], 'i');
            $old_data = mysqli_fetch_assoc($pre_res);
            
            // Upload new image
            $img_r = uploadImage($_FILES['icon'], AMENITIES_FOLDER);
            
            if($img_r == 'inv_img' || $img_r == 'inv_size' || $img_r == 'upd_failed'){
                echo $img_r;
            }
            else{
                // Delete old image
                if($old_data && $old_data['icon']){
                    deleteImage($old_data['icon'], AMENITIES_FOLDER);
                }
                
                // Update with new image
                $q = "UPDATE `amenities` SET `name`=?, `price`=?, `icon`=?, `description`=? WHERE `id`=?";
                $values = [$frm_data['name'], $frm_data['price'], $img_r, $frm_data['desc'], $amenity_id];
                $res = update($q, $values, 'sissi');
                echo $res;
            }
        }
        else{
            // Update without changing image
            $q = "UPDATE `amenities` SET `name`=?, `price`=?, `description`=? WHERE `id`=?";
            $values = [$frm_data['name'], $frm_data['price'], $frm_data['desc'], $amenity_id];
            $res = update($q, $values, 'sisi');
            echo $res;
        }
    }

?>
