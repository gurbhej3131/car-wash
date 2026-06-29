 <table id="example" class=" table    table-hover table-striped  ">
     <thead class="table-dark">
         <tr>
             <th>ID</th>
             <th>Name</th>
             <th>Email</th>
             <th>Mobile</th>
             <th>Address</th>
             <th>Car Brand</th>
             <th>Model</th>
             <th>Color</th>
             <th class="text-center">Action</th>
         </tr>
     </thead>
     <tbody>
         <?php
            $s = 1;
            while ($row = $result->fetch()) { ?>
             <tr>
                 <td class="fw-bold text-secondary"><?php echo $s++; ?></td>
                 <td><?php echo $row['name']; ?></td>
                 <td><span class="text-muted"><?php echo $row['email']; ?></span></td>
                 <td><?php echo $row['mobile']; ?></td>
                 <td><span class=""><?php echo $row['address']; ?></span></td>
                 <td><?php echo $row['brand']; ?></td>
                 <td><?php echo $row['model']; ?></td>
                 <td><?php echo $row['color']; ?></td>
                 <td>
                     <div class="d-flex gap-2 justify-content-center">
                         <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['id']; ?>">
                             Update
                         </button>

                         <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#staticBackdrop<?php echo $row['id']; ?>">
                             Delete
                         </button>
                     </div>

                     <div class="modal fade" id="editModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="editModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
                         <div class="modal-dialog modal-lg">
                             <div class="modal-content">
                                 <div class="modal-header">
                                     <h5 class="modal-title" id="editModalLabel<?php echo $row['id']; ?>">
                                         Edit Customer (ID: <?php echo $s++; ?>)
                                     </h5>
                                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                 </div>
                                 <div class="modal-body text-start">
                                     <form class="row g-3">
                                         <div class="col-md-6">
                                             <label class="form-label fw-semibold">Name</label>
                                             <input type="text" class="form-control" value="<?php echo $row['name']; ?>">
                                         </div>
                                         <div class="col-md-6">
                                             <label class="form-label fw-semibold">Email</label>
                                             <input type="email" class="form-control" value="<?php echo $row['email']; ?>">
                                         </div>
                                         <div class="col-md-6">
                                             <label class="form-label fw-semibold">Mobile</label>
                                             <input type="text" class="form-control" value="<?php echo $row['mobile']; ?>">
                                         </div>
                                         <div class="col-md-6">
                                             <label class="form-label fw-semibold">Address</label>
                                             <input type="text" class="form-control" value="<?php echo $row['address']; ?>">
                                         </div>
                                         <div class="col-md-6">
                                             <label class="form-label fw-semibold">Brand</label>
                                             <input type="text" class="form-control" value="<?php echo $row['brand']; ?>">
                                         </div>
                                         <div class="col-md-6">
                                             <label class="form-label fw-semibold">Model</label>
                                             <input type="text" class="form-control" value="<?php echo $row['model']; ?>">
                                         </div>
                                         <div class="col-md-6">
                                             <label class="form-label fw-semibold">Color</label>
                                             <input type="text" class="form-control" value="<?php echo $row['color']; ?>">
                                         </div>

                                     </form>
                                 </div>
                                 <div class="modal-footer">
                                     <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                     <button type="button" class="btn btn-primary">Save changes</button>
                                 </div>
                             </div>
                         </div>
                     </div>

                     <div class="modal fade" id="staticBackdrop<?php echo $row['id']; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                         <div class="modal-dialog modal-dialog-centered">
                             <div class="modal-content">
                                 <div class="modal-header border-0 pb-0">
                                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                 </div>
                                 <div class="modal-body text-center py-4">
                                     <h4 class="text-danger mb-2">Are you sure?</h4>
                                     <p class="text-muted mb-0">Do you really want to delete this booking record? This action cannot be undone.</p>
                                 </div>
                                 <div class="modal-footer border-0 pt-0 d-flex justify-content-center">
                                     <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">No, Cancel</button>
                                     <form class="deleteForm d-inline" method="POST">
                                         <input type="hidden" name="deleteid" value="<?php echo $row["id"]; ?>">
                                         <button type="submit" class="btn btn-danger px-4">Yes, Delete</button>
                                     </form>
                                 </div>
                             </div>
                         </div>
                     </div>

                 </td>
             </tr>
         <?php } ?>
     </tbody>
 </table>