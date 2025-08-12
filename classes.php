<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
    class word {
    var $id;
    var $word;
    var $translation;
    var $language;
    var $correctCount;
    var $incorrectCount;
    var $streak;
    var $dateAdded;
    var $lastSeen;
    var $hideUntil;
    var $othersSeen;
    var $Notes;
    var $dbHandle;

    // Initialisation function
    function __construct() {
        unset($dbfailed); // Check connection using this
        $this->dbHandle = @mysqli_connect("localhost", "root", "bob", "worddb") or
            $dbfailed = "Cannot select database: " . mysqli_connect_error();
        if(isset($dbfailed)) {
            die('<div class="alert alert-danger">Failed to connect to database: $dbfailed</div>\n'); } else {
            $this->dbHandle->query('SET NAMES utf8');
            }
    }

    function add($fromWord, $toWord, $language, $notes) {
        $sql="INSERT INTO worddb.words (word, translation, language, notes, dateAdded) VALUES ('".strtolower($fromWord)."', '".strtolower($toWord)."', '".$language."', '".$notes."', FROM_UNIXTIME(".time()."))";
        if(mysqli_query($this->dbHandle, $sql)){
            return (TRUE);
        } else {
            echo "ERROR: Could not execute $sql. " . mysqli_error($this.dbHandle)."<br/>\n";
            return(FALSE);
        };
    }

    function modify($id, $fromWord, $toWord, $notes) {
        $sql="UPDATE worddb.words SET word='".strtolower($fromWord)."', translation='".strtolower($toWord)."', Notes= '".$notes."' where id=".$id.";";
	echo $sql;
        if(mysqli_query($this->dbHandle, $sql)){
            return (TRUE);
        } else {
            echo "ERROR: Could not execute $sql. " . mysqli_error($this.dbHandle)."<br/>\n";
            return(FALSE);
        };
    }

    function delete($id) {
        $sql="DELETE FROM worddb.words WHERE id=".$id.";";
        if(mysqli_query($this->dbHandle, $sql)){
            return (TRUE);
        } else {
            echo "ERROR: Could not execute $sql. " . mysqli_error($this.dbHandle)."<br/>\n";
            return(FALSE);
        };
    }
    function update($id, $score) {
      $word = $this->getWord($id)[0];
      if ($score < 1) {
        //wrong guess
        $word->incorrectCount+=2;
        $word->streak=0;
      } else {
        $word->correctCount+=$score;
        $word->streak++;
      }

      $sql="UPDATE worddb.words SET correctCount = ".$word->correctCount.", incorrectCount =".$word->incorrectCount.", streak=".$word->streak.",
        lastSeen = FROM_UNIXTIME(".time().") WHERE id=".$word->id.";";
      if(mysqli_query($this->dbHandle, $sql)){
          return (TRUE);
      } else {
          echo "ERROR: Could not execute $sql. " . mysqli_error($this->dbHandle)."<br/>\n";
          return(FALSE);
      };
  }

  private function SQLquery($sql){

        $res = $this->dbHandle->query($sql);

        if ($res){
          if (strpos($sql,'SELECT') === false){
            return true;
          }
        }
        else{
          if (strpos($sql,'SELECT') === false){
            return false;
          }
          else{
            return null;
          }
        }

        $results = array();

        while ($row = mysqli_fetch_array($res)){

          $result = new SQLQueryResult();

          foreach ($row as $k=>$v){
            $result->$k = $v;
          }

          $results[] = $result;
        }
        return $results;
      }

      function getWords() {
	$sql= <<<EOS
        SELECT *, (correctCount-incorrectCount) as confidence
        FROM worddb.words
        HAVING confidence < 10
        OR
        streak < 1
        OR
        confidence <20 and lastSeen< date_add(date_add(CURDATE(), interval -1 DAY), interval  '23:59' hour_minute)
        OR
        confidence <30 and lastSeen< date_add(date_add(CURDATE(), interval -7 DAY), interval  '23:59' hour_minute)
        OR
        confidence <40 and lastSeen< date_add(date_add(CURDATE(), interval -14 DAY), interval  '23:59' hour_minute)
        OR
        confidence <50 and lastSeen< date_add(date_add(CURDATE(), interval -30 DAY), interval  '23:59' hour_minute)
        OR
        lastSeen< date_add(date_add(CURDATE(), interval -40 DAY), interval  '23:59' hour_minute)

        order by confidence asc, rand()
        ;
EOS;

	$sql= <<<EOS2
        SELECT *, (correctCount-incorrectCount) as confidence
        FROM worddb.words
        HAVING confidence < 10
        OR
        streak < 2
        OR
        now() > date_add(lastSeen, interval   (((correctCount-incorrectCount)) + (streak * datediff(curdate(),dateAdded)))  hour)
        order by rand()
        ;
EOS2;

        return $this->SQLquery($sql);
    }

    function getWord($wordID) {
      $sql= <<<EOS
      SELECT *
      FROM worddb.words
      where  id = $wordID;
EOS;
      return $this->SQLquery($sql);
  }

    function search($searchString) {
      $sql= "SELECT * FROM worddb.words where  word like '%$searchString%' or translation like '%$searchString%' or Notes like '%$searchString%';";
      return $this->SQLquery($sql);
  }

}

class SQLQueryResult {

    private $_results = array();

    public function __construct(){}

    public function __set($var,$val){
      $this->_results[$var] = $val;
    }

    public function __get($var){
      if (isset($this->_results[$var])){
        return $this->_results[$var];
      }
      else{
        return null;
      }
    }
  }
?>
