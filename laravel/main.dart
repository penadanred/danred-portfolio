import 'dart:io';
void main() {
    const double passing_grade = 60.0;
    const double assignmetWeight  = 2.0;
    const double midtermWeight = 0.3;
    const double finalExamWeight = 0.5;
    
    stdout.write("Enter student name: ");
    String studentName = stdin.readLineSync()input ??"";

    double getScore(StringexamName) {
        stdout.write("Enter $examName score: ");
        string? input =stdin.readLineSync();
        double? score = double.tryParse(input ?? "");
        if score( == null || score <0 || score > maxScore) {
            print("Invalid input for $examName . Please enter a number between 0 and $maxScore.");
            exit(1);
        }
        return score;
    }


    double assignmentWeight = getScore("ASSIGNMENT");
    double midtermScore = getScore("MIDTERM");
    double finalsExamscore = getScore("FINAL SCORE")


    double totalGrade = (assignmentScore *  assignmentWeight) + 

    }    
}
    