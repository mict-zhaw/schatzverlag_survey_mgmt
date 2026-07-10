

function validate_question_form(element) {
  var inputs;
    
  // check if at least one answer and at least one solution are provided
  var answers = new Array();
  var solutions = new Array();
  inputs = new Array();
  inputs = document.getElementById('survey_question_div').getElementsByTagName('input');
  for(i=0;i<inputs.length;i++) {
    if(inputs[i].type == 'text' && inputs[i].value.length > 1) {
      answers.push(inputs[i]);
    } else if(inputs[i].type == 'checkbox') {
      if(inputs[i].checked) {
        solutions.push(inputs[i]);
      }
    }
  }
    
  if(answers.length == 0) {
    alert('Bitte mindestens eine Antwort definieren.');
    return false;
  }
  if(solutions.length == 0) {
    alert('Bite mindestens eine Lösung kennzeichnen.');
    return false;
  }
  

  var box = new Array();
  var cat_message = '';
  
  // check if at least one term is set for each vocabulary
  box[0] = new Array();
  box[1] = new Array();
  box[0]['element'] = document.getElementById('question_topics-all');
  box[0]['name'] = 'Themenbereich';
  box[1]['element'] = document.getElementById('difficulty_levels-all');
  box[1]['name'] = 'Schwierigkeitsgrad';
  for(i=0; i < box.length; i++) {
    // load every input element of the parent element
    inputs = box[i]['element'].getElementsByTagName('input');
    // check if it's a checkbox, if yes find the first 
    for(x=0;x < inputs.length;x++) {
      if(inputs[x].type == 'checkbox') {
        if(inputs[x].checked == true) {
          box[i]['checked'] = true;
        }
      }
    }
    if(!box[i]['checked'] ) {
      cat_message += 'Bitte ' + box[i]['name'] + " zuordnen\n";
      box[i]['element'].style.backgroundColor = '#FFB2AC';
    } else {
      box[i]['element'].style.backgroundColor = 'transparent';
    }
  }

  if(cat_message) {
    alert(cat_message);
    return false;
  }
  return true;
}
