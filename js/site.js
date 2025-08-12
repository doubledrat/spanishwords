function comparable(word1, word2) {
  // takes 2 words and compares them ignoring spaces and case
  var w1=simplify(word1)
  var w2=simplify(word2)
  
  if (w1==w2) return true;
    
  return false;
}

function simplify(theWord) {
  // makes word lowercase, removes spaces, removes prefixes like to, el, la
  var w1=theWord.trim();
  w1=w1.replace(/^a /,"");
  w1=w1.replace(/^to /,"");
  w1=w1.replace(/^the /,"");
  w1=w1.replace(/^el /,"");
  w1=w1.replace(/^la /,"");
  w1=w1.replace(/ /g, "").toLowerCase().trim();
  return w1;
}

function accentFold (s) {
  // removes accents from string
    var accentMap = {
        'ñ':'n', 'á':'a', 'é':'e', 'í':'i','ó':'o','ú':'u'
      };
    if (!s) { return ''; }
    var ret = '';
    for (var i = 0; i < s.length; i++) {
      ret += accentMap[s.charAt(i)] || s.charAt(i);
    }
    return ret;
  };

function howDifferent(stringA, stringB) {
  // determines the number of characters different between strings a & b
  a=simplify(stringA).split('').sort();
  b=simplify(stringB).split('').sort();
  numDifferences=0
  while (a.length > 0 && b.length > 0) {
    //console.log(a.join('')+" "+b.join(''));
    if (a[0] != b[0]) {
      numDifferences++;
      if (a[0] > b[0]) b.shift(); else a.shift();
    } else {
      a.shift();
      b.shift();
    }
  }
  numDifferences+=a.length+b.length;
  return numDifferences;
}

function checkAnswer() {
    //hide all feedback
    document.querySelectorAll(".feedback").forEach(function(el){el.classList.add("hidden-answer")});
    timeNow = new Date();
    score = parseInt(document.getElementById('points').value);
    attempts = parseInt(document.getElementsByName('question')[0].getAttribute('data-attempts'));
    wrongAnswers = parseInt(document.getElementsByName('question')[0].getAttribute('data-wrong-answers'));
    console.log("a="+attempts+" s="+score);
    if (attempts > 0 && (score > 0 || wrongAnswers > 0)) {return true;} // already been here and got the correct answer
    timeToAnswer = (timeNow - startTime) /1000; // give extra credit for a fast answer
    console.log(timeToAnswer);
    yourAnswer = document.getElementsByName('answer')[0].value;
    theAnswer = document.getElementsByName('question')[0].getAttribute('data-answer');
    // there could be two answers separated by /
    theAnswer.split("/").forEach(possAnswer => {
      console.log(possAnswer+"="+yourAnswer+"?");
      if (comparable(possAnswer, yourAnswer)) {
        document.getElementById("the-answer").classList.remove("hidden-answer");  // show the correct answer dialogue
        document.getElementById("the-question").classList.add("correct");  // colour the question
        score=2;
      } else if (comparable(accentFold(possAnswer), accentFold(yourAnswer))) {
        document.getElementById("the-almost-answer").classList.remove("hidden-answer");  // show the almost correct answer dialogue
        document.getElementById("the-question").classList.add("almost");  // colour the question
        score=1;
      }
      if (score == 0) { // not correct, but is it close?
        numWrong=howDifferent(possAnswer, yourAnswer);
        console.log(numWrong);
        if (numWrong < 3) {
          // 0 = all the right letters but in the wrong order
          // 1 = a letter missing
          // 2 = one wrong letter
          attempts++;
          document.getElementsByName('question')[0].setAttribute('data-attempts', attempts);
          document.getElementById("the-scrambled-answer").classList.remove("hidden-answer");  // show the scrambled answer dialogue
          document.getElementById("the-question").classList.add("almost");  // colour the question
          switch (numWrong) {
            case 0:
              document.getElementById("the-scrambled-answer").innerText="CLOSE!  But you seem to have the letters scrambled.";
              console.log("case0");
              break;
            case 1:
              if (simplify(yourAnswer).length < simplify(possAnswer).length) {
                document.getElementById("the-scrambled-answer").innerText="CLOSE!  But you seem to have a letter missing.";
              } else {
                document.getElementById("the-scrambled-answer").innerText="CLOSE!  But you seem to have an extra letter.";
              }
              console.log("case1");
              break;
            case 2:
              console.log("case2");
              document.getElementById("the-scrambled-answer").innerText="CLOSE!  But you're one letter out.";
              break;

            default:
              document.getElementById("the-scrambled-answer").innerText="CLOSE!  Not quite right, but I'm not sure what's going on!";
              break;
          }
          document.getElementById("go").innerText="Try Again";
          // can't return from a foreach!  so can't use "return false;"
          score=-1;
        }
      }
    });  // end for each possible answer
    if (score == -1 ) { return false;} // got an almost correct answer
    if (score > 0 && timeToAnswer < theAnswer.length/2) score++ ; // give an extra point for a fast answer
    attempts++;
    document.getElementsByName('question')[0].setAttribute('data-attempts', attempts);
    document.getElementById("go").innerText="Next";
    if (score < 1) {
      document.getElementById("the-wrong-answer").classList.remove("hidden-answer");  // show the wrong answer dialogue
      document.getElementById("the-question").classList.add("wrong");  // colour the question
      document.getElementsByName('question')[0].setAttribute('data-wrong-answers', 1); // make a note of the fact we've had wrong answers
      return false;
    } else {
      document.getElementById('points').value=score;
      return false;
    }
}

