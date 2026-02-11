<?php

    namespace Tobya\Docto;

    use Illuminate\Support\Str;
    use Illuminate\Support\Collection;
    use Illuminate\Support\Facades\Process;

    class Docto
    {

        protected $input_dir_file;
        protected $output_dir_file;

        protected $filetype;
        protected $loglevel = null;

        protected Collection $parameters;

        protected array $command_run_output;

        public $ConvertedFiles = [];

        public function __construct()
        {
            $this->parameters = collect();
        }

        public function convert()
        {
            $doctoParam = $this->parameters->reduce(function ($parameterString, $parameterValue, $parameterName) {
                $parameterString .= " $parameterName \"$parameterValue\" ";
                return $parameterString;
            });
            $result = Process::command(config('docto.path') . $doctoParam)->run();
            echo $doctoParam;
            $this->command_run_result = $result;
            $this->command_run_output = explode ("\n", $result->output());
            $this->ConvertedFiles();
            print_r( $this->command_run_output);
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


        public function Parameter($parameter, $value = null,)
        {
            $this->parameters[$parameter] = $value;
            return $this;
        }

        public function ConvertedFiles()
        {
            if ( count($this->ConvertedFiles ) > 0){
                return $this->ConvertedFiles;

            }
            if ($this->command_run_output <> null){
                collect($this->command_run_output)->each(function ($line) {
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
