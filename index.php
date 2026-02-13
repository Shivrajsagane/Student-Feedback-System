<!DOCTYPE html>
<html>
  <head>
    <title>Student Feedback</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta http-equiv="content-Type" content="text/html; charset=utf-8" />
    <script type="application/x-javascript">
      addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false);
      function hideURLbar() { window.scrollTo(0, 1); }

      function toggleFeedbackForm() {
        const feedbackForm = document.getElementById('feedbackForm');
        feedbackForm.style.display = feedbackForm.style.display === 'none' ? 'block' : 'none';
      }
    </script>
    <link href="styles.css" rel="stylesheet" type="image/png" media="all" />
    <style>
      #feedbackForm {
        display: none; /* Initially hide the form */
      }
    </style>
  </head>

  <body>
  <form action="php/admin.php" method="POST">
      <div class="admin-login">
        <input type="submit" name="admin" value="Admin" id="admin" />
      </div>
    </form>
    <h1 class="main-heading">Welcome to the Feedback System</h1>

    <div class="container">
      <h3>To provide feedback, click the button below:</h3>

      <div class="feedback-button">
        <button onclick="toggleFeedbackForm()">Give Feedback</button>
      </div>

      <div id="feedbackForm">
        <h3>Fill this student feedback form so that we can make our teaching better.</h3>
        <form action="php/feedback.php" method="post" class="student-form">
          <div class="student-details">
            <label for="year">Academic Year</label>
            <select name="year" id="year">
              <option value="2023">2023</option>
              <option value="2024">2024</option>
              <option value="2025">2025</option>
            </select>
            <br />

            <label for="sem">Semester</label>
            <select name="sem" id="sem">
              <option value="1st">Sem 1</option>
              <option value="2nd">Sem 2</option>
              <option value="3rd">Sem 3</option>
              <option value="4th">Sem 4</option>
              <option value="5th">Sem 5</option>
              <option value="6th">Sem 6</option>
              <option value="7th">Sem 7</option>
              <option value="8th">Sem 8</option>
            </select>
            <br />

            <label for="date">Date of Feedback</label>
            <input type="date" id="date" name="date" />
            <br />

            <label for="branch">Branch</label>
            <select name="branch" id="branch">
              <option value="CSE">CSE</option>
              <option value="AIDS">AIDS</option>
              <option value="CIVIL">CIVIL</option>
              <option value="EXTC">EXTC</option>
            </select>
            <br />

            <label for="section">Section</label>
            <select name="section" id="section">
              <option value="A">Sec A</option>
              <option value="B">Sec B</option>
            </select>
            <br />

            <label for="subject">Subject</label>
            <select name="subject" id="subject">
              <option value="EIT">Ethics in IT</option>
              <option value="DSA">Data Structures and Algorithms</option>
              <option value="pp">Python Programming</option>
              <option value="EEM">Engineering Economics</option>
            </select>
            <br />
          </div>

          <div class="student-feedback">
            <!-- Feedback questions go here -->
            <h4>1) Has the Teacher covered entire Syllabus?</h4>
                    <label>
                        <input type="radio" id="ques-1-5" name="ques1" value="5" />
                        5- Excellent
                    </label>
                    <label>
                        <input type="radio" id="ques-1-4" name="ques1" value="4" />
                        4- Good
                    </label>
                    <label>
                        <input type="radio" id="ques-1-3" name="ques1" value="3" />
                        3- Average
                    </label>
                    <label>
                        <input type="radio" id="ques-1-2" name="ques1" value="2" />
                        2- Poor
                    </label>
                    <label>
                        <input type="radio" id="ques-1-1" name="ques1" value="1" />
                        1- Very Poor
                    </label>
                    <br /><br />
            <h4>2) Has the Teacher provided the study material?</h4>
                    <label>
                        <input type="radio" id="ques-1-5" name="ques1" value="5" />
                        5- Excellent
                    </label>
                    <label>
                        <input type="radio" id="ques-1-4" name="ques1" value="4" />
                        4- Good
                    </label>
                    <label>
                        <input type="radio" id="ques-1-3" name="ques1" value="3" />
                        3- Average
                    </label>
                    <label>
                        <input type="radio" id="ques-1-2" name="ques1" value="2" />
                        2- Poor
                    </label>
                    <label>
                        <input type="radio" id="ques-1-1" name="ques1" value="1" />
                        1- Very Poor
                    </label>
                    <br /><br />
            <h4>3) Have the faculty cleared your doubts?</h4>
                    <label>
                        <input type="radio" id="ques-1-5" name="ques1" value="5" />
                        5- Excellent
                    </label>
                    <label>
                        <input type="radio" id="ques-1-4" name="ques1" value="4" />
                        4- Good
                    </label>
                    <label>
                        <input type="radio" id="ques-1-3" name="ques1" value="3" />
                        3- Average
                    </label>
                    <label>
                        <input type="radio" id="ques-1-2" name="ques1" value="2" />
                        2- Poor
                    </label>
                    <label>
                        <input type="radio" id="ques-1-1" name="ques1" value="1" />
                        1- Very Poor
                    </label>
                    <br /><br />
            <h4>4) How was the teachers behaviour?</h4>
                    <label>
                        <input type="radio" id="ques-1-5" name="ques1" value="5" />
                        5- Excellent
                    </label>
                    <label>
                        <input type="radio" id="ques-1-4" name="ques1" value="4" />
                        4- Good
                    </label>
                    <label>
                        <input type="radio" id="ques-1-3" name="ques1" value="3" />
                        3- Average
                    </label>
                    <label>
                        <input type="radio" id="ques-1-2" name="ques1" value="2" />
                        2- Poor
                    </label>
                    <label>
                        <input type="radio" id="ques-1-1" name="ques1" value="1" />
                        1- Very Poor
                    </label>
                    <br /><br />
            <h4>5) Did you understood the syllabus taught by the teacher?</h4>
                    <label>
                        <input type="radio" id="ques-1-5" name="ques1" value="5" />
                        5- Excellent
                    </label>
                    <label>
                        <input type="radio" id="ques-1-4" name="ques1" value="4" />
                        4- Good
                    </label>
                    <label>
                        <input type="radio" id="ques-1-3" name="ques1" value="3" />
                        3- Average
                    </label>
                    <label>
                        <input type="radio" id="ques-1-2" name="ques1" value="2" />
                        2- Poor
                    </label>
                    <label>
                        <input type="radio" id="ques-1-1" name="ques1" value="1" />
                        1- Very Poor
                    </label>
                    <br /><br />
                    <h4>6) Any Remarks</h4>
            <textarea name="remarks" rows="5"></textarea>
            <br /><br />
          </div>

          <div class="submit-form">
            <input type="submit" name="submit" value="Submit" id="submit" />
          </div>
        </form>
      </div>
      <br />
    </div>
  </body>
</html>
