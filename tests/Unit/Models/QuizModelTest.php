<?php
/**
 * QuizModel Unit Tests - EnglishDoAn QA Automation
 */

class QuizModelTest extends TestCase
{
    private QuizModel $quizModel;
    private ReflectionMethod $compareMethod;

    public function setUp(): void
    {
        parent::setUp();
        $this->quizModel = new QuizModel();
        $this->compareMethod = new ReflectionMethod(QuizModel::class, 'compareAnswers');
        $this->compareMethod->setAccessible(true);
    }

    private function compare(string $user, string $correct, string $type): bool
    {
        return (bool)$this->compareMethod->invoke($this->quizModel, $user, $correct, $type);
    }

    public function testCompareAnswersMcqSingle(): void
    {
        $this->assertTrue($this->compare('A', 'A', 'mcq_single'));
        $this->assertTrue($this->compare('a', 'A', 'mcq_single'));
        $this->assertTrue($this->compare(' B ', 'B', 'mcq_single'));
        
        $this->assertFalse($this->compare('A', 'B', 'mcq_single'));
        $this->assertFalse($this->compare('', 'A', 'mcq_single'));
    }

    public function testCompareAnswersMcqMultiple(): void
    {
        // Order independent
        $this->assertTrue($this->compare('A,B', 'A,B', 'mcq_multiple'));
        $this->assertTrue($this->compare('B,A', 'A,B', 'mcq_multiple'));
        $this->assertTrue($this->compare('b, a', 'A, B', 'mcq_multiple'));
        
        // Mismatch
        $this->assertFalse($this->compare('A,B,C', 'A,B', 'mcq_multiple'));
        $this->assertFalse($this->compare('A', 'A,B', 'mcq_multiple'));
        $this->assertFalse($this->compare('', 'A,B', 'mcq_multiple'));
    }

    public function testCompareAnswersTrueFalseNotGiven(): void
    {
        // TRUE / FALSE / NOT GIVEN variations
        $this->assertTrue($this->compare('TRUE', 'True', 'true_false_ng'));
        $this->assertTrue($this->compare('T', 'True', 'true_false_ng'));
        $this->assertTrue($this->compare('True', 'T', 'true_false_ng'));
        
        $this->assertTrue($this->compare('FALSE', 'False', 'true_false_ng'));
        $this->assertTrue($this->compare('F', 'False', 'true_false_ng'));
        
        $this->assertTrue($this->compare('NOT GIVEN', 'NG', 'true_false_ng'));
        $this->assertTrue($this->compare('ng', 'Not Given', 'true_false_ng'));
        
        $this->assertFalse($this->compare('True', 'False', 'true_false_ng'));
        $this->assertFalse($this->compare('NG', 'True', 'true_false_ng'));
    }

    public function testCompareAnswersFillIn(): void
    {
        // Multiple acceptable variants separated by /
        $correct = 'color / colour';
        $this->assertTrue($this->compare('color', $correct, 'fill_in'));
        $this->assertTrue($this->compare('Colour', $correct, 'fill_in'));
        $this->assertTrue($this->compare(' COLOR ', $correct, 'fill_in'));
        
        $this->assertFalse($this->compare('coloring', $correct, 'fill_in'));
        $this->assertFalse($this->compare('', $correct, 'fill_in'));
    }

    public function testGenerateAndVerifyAccessCode(): void
    {
        $code = $this->quizModel->generateAccessCode();
        $this->assertIsString($code);
        $this->assertEquals(5, strlen($code));
        $this->assertTrue(ctype_digit($code));

        // Create a test quiz with access code
        $quizId = (int)$this->quizModel->create([
            'title'       => 'QA Access Code Quiz',
            'category'    => 'test',
            'skill_type'  => 'reading',
            'access_code' => $code,
            'is_active'   => 1
        ]);

        $this->assertTrue($this->quizModel->verifyAccessCode($quizId, $code));
        $this->assertFalse($this->quizModel->verifyAccessCode($quizId, '99999'));
        $this->assertFalse($this->quizModel->verifyAccessCode($quizId, ''));

        // Clean up
        $this->quizModel->delete($quizId);
    }
}
