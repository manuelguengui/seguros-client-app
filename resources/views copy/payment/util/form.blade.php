<section class="row mt-3 mb-1">
  <div class="col-6 col-sm-5 col-md-5">
    <div>
      <label for="student" class="form-label m-0">Estudante</label>
      <input type="text" name="student" required list="students" id="student" class="form-control shadow-none">
      <datalist id="students">
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3">3</option>
      </datalist>
    </div>
  </div>


  <div class="col-6 col-sm-5 col-md-3">
      <label for="course" class="form-label m-0">Curso</label>
      <select name="course" id="course" required class="form-control shadow-none">
        <option value="">Selecione o curso</option>
      </select>
  </div>
</section>