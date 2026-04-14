@if (session()->has("success"))
     <div class="col-8 col-md-4 alert alert-dismissible alert-success m-0 p-0">
     <div class="toast-container mt-3" role="alert">
         <section class="toast show mx-auto">
             <section class="toast-header">
                 <div class="text-success">
                     <i class="bi-info-circle me-1"></i>
                     <strong>Informação</strong>
                 </div>
                 <button class="btn-close ms-auto" data-bs-dismiss="alert"></button>
             </section>
             <section class="toast-body">
                <p>{{session("success")}}</p>
             </section>
         </section>
     </div>
 </div>
@endif