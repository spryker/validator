<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Shared\Validation\Constraints;

use Codeception\Configuration;
use Spryker\Shared\Validator\Constraints\File;
use Spryker\Shared\Validator\Constraints\FileValidator;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Test\ConstraintValidatorTestCase;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Shared
 * @group Validation
 * @group Constraints
 * @group FileValidatorTest
 * Add your own group annotations below this line
 */
class FileValidatorTest extends ConstraintValidatorTestCase
{
    /**
     * @var string
     */
    protected const ERROR_MIME_TYPES_MESSAGE = 'ERROR_MIME_TYPES_MESSAGE';

    /**
     * @var string
     */
    protected const ERROR_EXTENSIONS_MESSAGE = 'ERROR_EXTENSIONS_MESSAGE';

    /**
     * @var string
     */
    protected const ERROR_EMPTY_TYPE_MESSAGE = 'ERROR_EMPTY_TYPE_MESSAGE';

    /**
     * @var string
     */
    protected const MIME_TYPE_PLAIN = 'text/plain';

    /**
     * @var string
     */
    protected const MIME_TYPE_PNG = 'image/png';

    /**
     * @var string
     */
    protected const EXTENSION_TXT = 'txt';

    /**
     * @var string
     */
    protected const EXTENSION_PNG = 'png';

    /**
     * @var string
     */
    protected const TEST_FILE_NAME = 'file-validator-test.txt';

    protected const string PARAMETER_FILE = '{{ file }}';

    /**
     * @var string
     */
    protected string $filePath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->filePath = $this->createFile();
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        $this->removeFile($this->filePath);
    }

    public function testShouldReturnErrorWhenMimeTypeIsNotAllowed(): void
    {
        // Arrange
        $uploadedFile = $this->createUploadedFile(static::MIME_TYPE_PLAIN);
        $fileConstraint = $this->createFileConstraint([static::MIME_TYPE_PNG]);

        // Act
        $this->validator->validate($uploadedFile, $fileConstraint);

        // Assert
        $fileParameter = $this->getRaisedFileParameter();
        $this->assertContains($fileParameter, $this->getSupportedFileParameters($uploadedFile));
        $this->buildViolation(static::ERROR_MIME_TYPES_MESSAGE)->setParameters([
            static::PARAMETER_FILE => $fileParameter,
            '{{ type }}' => sprintf('"%s"', static::MIME_TYPE_PLAIN),
            '{{ types }}' => sprintf('"%s"', static::MIME_TYPE_PNG),
            '{{ name }}' => sprintf('"%s"', $uploadedFile->getClientOriginalName()),
        ])->setCode(File::INVALID_MIME_TYPE_ERROR)->assertRaised();
    }

    public function testShouldReturnSuccessWhenMimeTypeIsAllowed(): void
    {
        // Arrange
        $uploadedFile = $this->createUploadedFile(static::MIME_TYPE_PLAIN);
        $fileConstraint = $this->createFileConstraint([static::MIME_TYPE_PLAIN]);

        // Act
        $this->validator->validate($uploadedFile, $fileConstraint);

        // Assert
        $this->assertNoViolation();
    }

    public function testShouldReturnErrorWhenExtensionIsNotAllowed(): void
    {
        // Arrange
        $uploadedFile = $this->createUploadedFile(static::MIME_TYPE_PLAIN);
        $fileConstraint = $this->createFileConstraint([], [static::EXTENSION_PNG]);

        // Act
        $this->validator->validate($uploadedFile, $fileConstraint);

        // Assert
        $fileParameter = $this->getRaisedFileParameter();
        $this->assertContains($fileParameter, $this->getSupportedFileParameters($uploadedFile));
        $this->buildViolation(static::ERROR_EXTENSIONS_MESSAGE)->setParameters([
            static::PARAMETER_FILE => $fileParameter,
            '{{ extension }}' => sprintf('"%s"', static::EXTENSION_TXT),
            '{{ extensions }}' => sprintf('"%s"', static::EXTENSION_PNG),
            '{{ name }}' => sprintf('"%s"', $uploadedFile->getClientOriginalName()),
        ])->setCode(File::INVALID_EXTENSION_ERROR)->assertRaised();
    }

    public function testShouldReturnSuccessWhenExtensionIsAllowed(): void
    {
        // Arrange
        $uploadedFile = $this->createUploadedFile(static::MIME_TYPE_PLAIN);
        $fileConstraint = $this->createFileConstraint([], [static::EXTENSION_TXT]);

        // Act
        $this->validator->validate($uploadedFile, $fileConstraint);

        // Assert
        $this->assertNoViolation();
    }

    public function testShouldReturnErrorWhenIsEmptyMimeTypesConstraintEnabledAndEmptyListsOfMimeTypesAndExtensionsAreProvided(): void
    {
        // Arrange
        $uploadedFile = $this->createUploadedFile(static::MIME_TYPE_PLAIN);
        $fileConstraint = $this->createFileConstraint([], [], true);

        // Act
        $this->validator->validate($uploadedFile, $fileConstraint);

        // Assert
        $this->buildViolation(static::ERROR_EMPTY_TYPE_MESSAGE)
            ->assertRaised();
    }

    public function testShouldReturnSuccessWhenIsEmptyMimeTypesConstraintDisabledAndEmptyListsOfMimeTypesAndExtensionsAreProvided(): void
    {
        // Arrange
        $uploadedFile = $this->createUploadedFile(static::MIME_TYPE_PLAIN);
        $fileConstraint = $this->createFileConstraint();

        // Act
        $this->validator->validate($uploadedFile, $fileConstraint);

        // Assert
        $this->assertNoViolation();
    }

    protected function createValidator(): ConstraintValidator
    {
        return new FileValidator();
    }

    /**
     * @param list<string> $mimeTypes
     * @param list<string> $extensions
     * @param bool $isEmptyTypesValidationEnabled
     *
     * @return \Spryker\Zed\FileManagerGui\Communication\Form\Validator\Constraints\File
     */
    protected function createFileConstraint(array $mimeTypes = [], array $extensions = [], bool $isEmptyTypesValidationEnabled = false): File
    {
        return new File([
            'mimeTypes' => $mimeTypes,
            'mimeTypesMessage' => static::ERROR_MIME_TYPES_MESSAGE,
            'extensions' => $extensions,
            'extensionsMessage' => static::ERROR_EXTENSIONS_MESSAGE,
            'isEmptyTypesValidationEnabled' => $isEmptyTypesValidationEnabled,
            'emptyTypesMessage' => static::ERROR_EMPTY_TYPE_MESSAGE,
        ]);
    }

    protected function getRaisedFileParameter(): ?string
    {
        $violations = $this->context->getViolations();

        if ($violations->count() === 0) {
            return null;
        }

        return $violations->get(0)->getParameters()[static::PARAMETER_FILE] ?? null;
    }

    /**
     * symfony/validator 7.4.26 and later name an uploaded file by its client name, earlier versions by its path on disk.
     *
     * @return list<string>
     */
    protected function getSupportedFileParameters(UploadedFile $uploadedFile): array
    {
        return [
            sprintf('"%s"', $uploadedFile->getClientOriginalName()),
            sprintf('"%s"', $uploadedFile->getPathname()),
        ];
    }

    protected function createUploadedFile(string $mimeType): UploadedFile
    {
        return new UploadedFile($this->filePath, static::TEST_FILE_NAME, $mimeType, null, true);
    }

    protected function createFile(): string
    {
        if (!is_dir(Configuration::dataDir())) {
            mkdir(Configuration::dataDir(), 0777, true);
        }

        $filePath = sprintf('%s%s', Configuration::dataDir(), static::TEST_FILE_NAME);
        file_put_contents($filePath, 'test');

        return $filePath;
    }

    protected function removeFile(string $filePath): void
    {
        unlink($filePath);
    }
}
