<?php

namespace Tests\Services\Filesystem;

use Base\Contracts\Reference\Filesystem\FilesystemFunctionsInterface;
use Base\Services\Filesystem\FilesystemService;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\TestCase;

class FilesystemServiceTest extends TestCase
{
    private FilesystemFunctionsInterface $filesystem;
    private FilesystemService $service;
    
    public function test_success_createDir_calls_mkdir(): void
    {
        $dir = 'D:Test\Folder1/Folder2';
        
        $this->filesystem->method('isDir')->willReturn(false);
        
        $this->filesystem->expects($this->once())->method('mkdir');
        
        $this->assertEquals('D:Test/Folder1/Folder2', $this->service->createDir($dir));
    }

    public function test_success_createDir_not_calls_mkdir(): void
    {
        $dir = 'D:Test\Folder1/Folder2';
        
        $this->filesystem->method('isDir')->willReturn(true);
        
        $this->filesystem->expects($this->never())->method('mkdir');
        
        $this->assertEquals('D:Test/Folder1/Folder2', $this->service->createDir($dir));
    }

    public function test_success_createFile(): void
    {
        $file = 'testfile.php';
        $text = 'Test text';
        
        $this->filesystem->method('isFile')->willReturn(false);
        
        $this->filesystem->expects($this->once())->method('filePutContents')->willReturn(7);
        
        $this->assertIsInt($this->service->createFile($file, $text));
    }

    public function test_fail_createFile(): void
    {
        $file = 'testfile.php';
        $text = 'Test text';
        
        $this->filesystem->method('isFile')->willReturn(false);
        
        $this->filesystem->expects($this->once())->method('filePutContents')->willReturn(false);
        
        $this->assertFalse($this->service->createFile($file, $text));
    }

    public function test_fail_createFile_with_exception(): void
    {
        $this->expectException(\LogicException::class);
        
        $file = 'testfile.php';
        $text = 'Test text';
        
        $this->filesystem->method('isFile')->willReturn(true);
        
        $this->filesystem->expects($this->never())->method('filePutContents');
        
        $this->service->createFile($file, $text);
    }

    #[AllowMockObjectsWithoutExpectations]
    public function test_success_fileGetContents(): void
    {
        $this->assertIsString($this->service->fileGetContents('testfile.php'));
    }

    #[AllowMockObjectsWithoutExpectations]
    public function test_success_removeFile(): void
    {
        $this->filesystem->method('isFile')->willReturn(true);
        $this->filesystem->method('unlink')->willReturn(true);
        
        $this->assertTrue($this->service->removeFile('testfile.php'));
    }

    public function test_fail_removeFile(): void
    {
        $this->filesystem->method('isFile')->willReturn(false);
        $this->filesystem->expects($this->never())->method('unlink');
        
        $this->assertFalse($this->service->removeFile('testfile.php'));
    }

    #[\Override]
    protected function setUp(): void
    {
        $this->filesystem = $this->createMock(FilesystemFunctionsInterface::class);
        
        $this->service = new FilesystemService($this->filesystem);
    }
}
