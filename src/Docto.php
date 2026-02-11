<?php

    namespace Tobya\Docto;

    use Illuminate\Support\Collection;
    use Illuminate\Support\Facades\Process;

    class Docto
    {

        protected $input_dir_file;
        protected $output_dir_file;

        protected $filetype;
        protected $loglevel = null;

        protected Collection $parameters;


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
            print_r( $result->output());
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
    }
