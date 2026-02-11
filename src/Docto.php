<?php

    namespace Tobya\Docto;

    use Illuminate\Support\Str;
    use Illuminate\Support\Collection;
    use Illuminate\Support\Facades\Process;

    class Docto extends CLITool
    {

        protected $input_dir_file;
        protected $output_dir_file;

        protected $filetype;
        protected $loglevel = null;



        public $ConvertedFiles = [];



        public function convert()
        {

            $doctoParam = $this->build_commandline();
            $result = Process::command( $doctoParam)->run();
            echo $doctoParam;
            $this->command_run_result = $result;
            $this->command_run_output_array = explode ("\n", $result->output());
            $this->ConvertedFiles();
            print_r( $this->command_run_output_array);
            print_r( $this->ConvertedFiles());

    }


        public function input($value,)
        {
            return $this->parameter('-f', $value);

        }

        public function output($value,)
        {
            return $this->parameter('-o', $value);

        }

        public function format($value,)
        {
            return $this->parameter('-t', $value);
        }

        public function getEXEPath()
        {
            return config('docto.path');
        }


        public function ConvertedFiles()
        {
            if ( count($this->ConvertedFiles ) > 0){
                return $this->ConvertedFiles;

            }
            if ($this->command_run_output_array <> null){
                collect($this->command_run_output_array)->each(function ($line) {
                    //File Converted: C:\DriveETemp\OutputsAB\thisisoutputfilename.pdf
                    $sline = Str($line);
                    if($sline->contains('File Converted:')){
                         $fn = $sline->after('File Converted:');
                         $this->ConvertedFiles[] = trim($fn);
                    }
                });
            }
            return $this->ConvertedFiles;
        }
    }
