<?php

  namespace Tobya\Docto;

  use Illuminate\Support\Collection;

  class CLITool
  {

        protected Collection $parameters;

        protected  $command_run_result;
        protected array $command_run_output_array;

        protected string $commandline_with_params;

        public function __construct()
        {
            $this->parameters = collect();
        }

        public function Parameter($parameter, $value = '')
        {
            $this->parameters[$parameter] = $value;
            return $this;
        }

        public function build_commandline(){
               $cmdLine_with_Params = $this->parameters->reduce(function ($parameterString, $parameterValue, $parameterName) {
                $parameterString .= " $parameterName \"$parameterValue\" ";
                return $parameterString;
            });
               $this->commandline_with_params = $this->getEXEPath() . ' ' . $cmdLine_with_Params;
               return $this->commandline_with_params;
        }

      /**
       * Full path to exe, should be overwritten
       * @return string
       */
        public function getEXEPath(){
            return '';
        }
  }
