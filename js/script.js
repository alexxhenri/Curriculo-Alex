document.addEventListener('DOMContentLoaded', function() {
  const dataInput = document.getElementById('data_nasc');
  const idadeInput = document.getElementById('idade');
  function calcIdade(value) {
    if(!value) { idadeInput.value = ''; return; }
    const hoje = new Date();
    const nasc = new Date(value);
    let idade = hoje.getFullYear() - nasc.getFullYear();
    const m = hoje.getMonth() - nasc.getMonth();
    if (m < 0 || (m === 0 && hoje.getDate() < nasc.getDate())) idade--;
    idadeInput.value = idade;
  }
  dataInput && dataInput.addEventListener('change', function(e){ calcIdade(e.target.value); });
  function addField(btnId, wrapperId, html) {
    document.getElementById(btnId).addEventListener('click', function(){
      const wrapper = document.getElementById(wrapperId);
      const div = document.createElement('div'); div.innerHTML = html;
      wrapper.appendChild(div);
    });
  }
  addField('addFormacao', 'formacoesWrapper', '<input type="text" class="form-control mb-2" name="formacao[]" placeholder="Curso - Instituição">');
  addField('addExp', 'expWrapper', '<input type="text" class="form-control mb-2" name="experiencia[]" placeholder="Cargo - Empresa"><textarea class="form-control" name="exp_desc[]" rows="2" placeholder="Descrição"></textarea>');
  addField('addRef', 'refWrapper', '<input type="text" class="form-control" name="referencia[]" placeholder="Nome - Contato">');
});