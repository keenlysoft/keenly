<?php
/**
 * This file is part of keenly from.
 * @author brain_yang<qiaopi520@qq.com>
 * (c) brain_yang
 * github: https://github.com/keenlysoft/
 * @time 2018年5月27日
 * For the full copyright and license information, please view the LICENSE
 */
namespace keenly\routes;


use keenly\view\k;
/**
 * @name   keenly is php Frame
 * @method static get(['api'=>'home@api','getname'=>'home@getname']);
 * @method static post(['api'=>'home@api','getname'=>'home@getname']);
 * @method static api('request'['api'=>'home@api']);
 * @method static put(string $route, mixed $handler, array $opts = [])
 * @method static delete(string $route, mixed $handler, array $opts = [])
 * @method static options(string $route, mixed $handler, array $opts = [])
 * @method static head(string $route, mixed $handler, array $opts = [])
 * @method static search(string $route, mixed $handler, array $opts = [])
 * @method static connect(string $route, mixed $handler, array $opts = [])
 * @method static trace(string $route, mixed $handler, array $opts = [])
 * @method static any(string $route, mixed $handler, array $opts = [])
 * @author jack_yang
 * @link
 *
 */
class routes extends BaseRoutes{
    
    const req = 'API';
    
    const HTTP_Method = [
            'GET',
            'HEAD',
            'POST',
            'PUT',
            'PATCH',
            'DELETE',
            'CONNECT',
            'OPTIONS',
            'TRACE',
            'API'
    ];
    
    
    private static  $Rule = [];
    
    private static $Uri = [];
    
    private static $funcback = [];
    
    private static $PathParams = [];
    
    private static $Ruri;
    
    private static $Rmethod;
    
    private static $interest = [];
    
    
    public static function  __callstatic($method,$params){
        self::set_error_Model();
        if(strtoupper($method) == self::req){
            
            
        }else{
            $Rule = $method;
            $uri = strpos($params[0], DIRECTORY_SEPARATOR) === 0 ? $params[0] : DIRECTORY_SEPARATOR . $params[0];
            self::$PathParams[$uri][] = $params[1];
            $funcback = $params['1'];
            array_push(self::$PathParams[$uri], $method);
            array_push(self::$Rule, $Rule);
            array_push(self::$Uri, $uri);
            array_push(self::$funcback, $funcback);
        }
        
    }
    
    
    
    public  static  function  keenly(){
        self::$Ruri = parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
        self::$Rmethod = $_SERVER['REQUEST_METHOD'];
        if (!self::RequestValidation(self::$Rmethod,self::$Ruri)) {
            return ;
        }
        if(in_array(strtolower(self::$Rmethod), self::$Rule) && in_array(strtoupper(self::$Rmethod), self::HTTP_Method)){
            if(in_array(strtolower(self::$Ruri), self::$Uri)){
                if(strpos(self::$PathParams[self::$Ruri]['0'], '@')){
                    $path = explode('@', self::$PathParams[self::$Ruri]['0']);
                    self::InstancePath($path);
                    return ;
                }
            }else{
                self::allRule();
                return ;
            }
        }
        self::error();
    }
    
    
    //@todo view web
    private static  function error(){
        $protocol = isset($_SERVER['SERVER_PROTOCOL']) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.1';
        header($protocol." 404 Not Found");
        k::render('404');
    }
    //
    private static function allRule(){
        if (self::hasCatchAll(self::$Rmethod, self::$PathParams)) {
            $pathurl = mb_substr(self::$Ruri, 1);
            $pathMethod = explode(DIRECTORY_SEPARATOR, $pathurl);
            if(!self::isValidPath($pathMethod)){
                self::error();
                return ;
            }
            self::InstancePath($pathMethod);
            return ;
        }
        self::error();
    }

    private static function hasCatchAll($method, array $routes)
    {
        return isset($routes['/(:all)'][1]) && $routes['/(:all)'][1] === strtolower($method);
    }

    private static function isValidPath(array $path){
        if(count($path) < 1 || count($path) > 3){
            return false;
        }
        foreach($path as $segment){
            if(!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $segment)){
                return false;
            }
        }
        return true;
    }
    
    
    private static  function InstancePath($path){
        $c = self::$C['routes'];
        if(count($path) > 2 ){
            $class = $path['0'].'\\'.$c['routesName'].'\\'.$path['1'].$c['routesClass'];
            $fun = $path['2'];
        }else{
            $routesClass = (DIRECTORY_SEPARATOR == self::$Ruri)?
            $c['default_index'].'\\'.$c['routesName'].'\\'.$path['0'].$c['routesClass']:
            $c['default_index'].'\\'. $c['routesName'].'\\'.$path['0'].$c['routesClass'];//The default judgment index
            $class = $routesClass;
            $fun = empty($path['1'])?$c['default_index']:$path['1'];
        }
        self::call_fun($class, $fun);
    }
    
    private static  function call_fun($class,$fun){
        
        if (!class_exists($class)) {
            // PSR-4 filenames on case-sensitive filesystems may start with a capital.
            $parts = explode('\\', $class);
            $controller = array_pop($parts);
            $class = implode('\\', $parts).'\\'.ucfirst($controller);
        }
        if (!class_exists($class) || !self::isCallableAction($class, $fun)) {
            self::error();
            return;
        }
        self::interest($class)->$fun();
    }
    
    /**
     * @name func
     *
     * @param unknown $method
     * @param unknown $uri
     */
    private static function RequestValidation($method,$uri){
        if(strtolower($method) != (isset(self::$PathParams[$uri])?self::$PathParams[$uri]['1']:strtolower($method))){
            self::error();
            return false;
        }
        return true;
    }

    private static function isCallableAction($control, $fun){
        if (!is_string($fun) || !preg_match('/^[A-Za-z][A-Za-z0-9_]*$/D', $fun)) {
            return false;
        }
        if (!method_exists($control, $fun)) {
            return false;
        }
        $method = new \ReflectionMethod($control, $fun);
        return $method->isPublic() && !$method->isStatic() && $method->getNumberOfRequiredParameters() === 0;
    }
    
    /**
     * @name interest instantiation class
     * @param classname $class
     * @return mixed|unknown
     */
    
    private static function  interest($class){
        $classNum = md5($class);
        if(isset(self::$interest[$classNum]) && !empty(self::$interest[$classNum])){
            return self::$interest[$classNum];
        }
        return self::$interest[$classNum] = new $class();
    }
    
    
    
    private static function push($url)
    {
        $client = new \swoole_client(SWOOLE_TCP | SWOOLE_KEEP);
        if (!$client->connect('0.0.0.0', 9501, -1))
        {
            exit("connect failed. Error: {$client->errCode}\n");
        }
        $client->send($url);
        $response = $client->recv();
        $client->close();
        return $response;
    }
    
}
